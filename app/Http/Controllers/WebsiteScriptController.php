<?php

namespace App\Http\Controllers;

use App\Models\{Activity, WebsiteScript};
use App\Services\{WebsiteIntegrations, WebsiteSnippet};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\{Rule, ValidationException};

class WebsiteScriptController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'placement' => ['nullable', Rule::in(array_keys(WebsiteIntegrations::PLACEMENTS))],
            'status' => ['nullable', 'in:enabled,disabled'],
            'sort' => ['nullable', 'in:priority,name,updated_at'],
        ]);
        $items = WebsiteScript::query()
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where('name', 'like', '%'.$term.'%'))
            ->when($filters['placement'] ?? null, fn ($query, $placement) => $query->where('placement', $placement))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('enabled', $status === 'enabled'))
            ->orderBy($filters['sort'] ?? 'priority', ($filters['sort'] ?? '') === 'updated_at' ? 'desc' : 'asc')
            ->orderBy('id')->paginate(20)->withQueryString();

        return view('centre.website-scripts', ['items' => $items, 'filters' => $filters, 'targets' => $this->targetOptions()]);
    }

    public function create()
    {
        return $this->edit(new WebsiteScript(['placement' => 'head', 'strategy' => 'normal', 'scope' => 'selected', 'priority' => 100]));
    }

    public function edit(WebsiteScript $websiteScript)
    {
        return view('centre.website-script-form', ['item' => $websiteScript, 'targets' => $this->targetOptions()]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new WebsiteScript);
    }

    public function update(Request $request, WebsiteScript $websiteScript)
    {
        return $this->save($request, $websiteScript);
    }

    private function save(Request $request, WebsiteScript $script)
    {
        $values = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:15000'],
            'placement' => ['required', Rule::in(array_keys(WebsiteIntegrations::PLACEMENTS))],
            'scope' => ['required', 'in:global,selected'],
            'targets' => ['exclude_unless:scope,selected', 'required_if:scope,selected', 'array', 'max:300'],
            'targets.*' => ['bail', 'required', 'string', 'max:64', 'distinct', function ($attribute, $value, $fail) {
                [$route, $id] = array_pad(explode(':', $value, 2), 2, null);
                if ($id === null && isset(WebsiteIntegrations::ROUTES[$route])) {
                    return;
                }
                $model = WebsiteIntegrations::RECORDS[$route][0] ?? null;
                if ($model && is_string($id) && preg_match('/^[1-9][0-9]{0,17}$/D', $id) && $model::whereKey($id)->exists()) {
                    return;
                }
                $fail('Select a valid public route or existing content record.');
            }],
            'strategy' => ['required', 'in:normal,async,defer'],
            'enabled' => ['required', 'boolean'],
            'priority' => ['required', 'integer', 'between:0,100000'],
        ]);

        $this->validateContent($values['content'], $values['placement'], $values['strategy']);
        DB::transaction(function () use ($request, $script, $values) {
            $script->fill($values + ['targets' => null, 'description' => null, 'updated_by' => $request->user()->id]);
            if (!$script->exists) {
                $script->created_by = $request->user()->id;
            }
            $script->save();
            Activity::record('Website script saved', 'Website script #'.$script->id);
        });

        return redirect()->route('website-scripts.edit', $script)->with('success', 'Website script saved.');
    }

    public function status(Request $request, WebsiteScript $websiteScript)
    {
        $values = $request->validate(['enabled' => ['required', 'boolean']]);
        DB::transaction(function () use ($request, $websiteScript, $values) {
            $script = WebsiteScript::whereKey($websiteScript->id)->lockForUpdate()->firstOrFail();
            if ($values['enabled']) {
                $this->validateContent($script->content, $script->placement, $script->strategy);
            }
            $script->update($values + ['updated_by' => $request->user()->id]);
            Activity::record($script->enabled ? 'Website script enabled' : 'Website script disabled', 'Website script #'.$script->id);
        });
        return back()->with('success', 'Website script status updated.');
    }

    public function destroy(WebsiteScript $websiteScript)
    {
        DB::transaction(function () use ($websiteScript) {
            $websiteScript->delete();
            Activity::record('Website script deleted', 'Website script #'.$websiteScript->id);
        });
        return redirect()->route('website-scripts.index')->with('success', 'Website script deleted.');
    }

    private function validateContent(string $content, string $placement, string $strategy): void
    {
        try {
            app(WebsiteSnippet::class)->tags($content, $placement, $strategy);
        } catch (\InvalidArgumentException $exception) {
            throw ValidationException::withMessages(['content' => $exception->getMessage()]);
        }
    }

    private function targetOptions(): array
    {
        $groups = ['Public routes' => WebsiteIntegrations::ROUTES];
        foreach (WebsiteIntegrations::RECORDS as $route => [$model, $column, $label]) {
            $groups[$label] = $model::orderBy($column)->pluck($column, 'id')
                ->mapWithKeys(fn ($name, $id) => [$route.':'.$id => $name])->all();
        }
        return $groups;
    }
}
