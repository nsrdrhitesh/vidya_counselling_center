<?php

namespace App\Services;

use InvalidArgumentException;
use JsonException;
use stdClass;

class InitiativeSchema
{
    public function parse(?string $input): ?array
    {
        if (blank($input)) {
            return null;
        }
        try {
            $data = json_decode($input, false, 32, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new InvalidArgumentException('Enter valid JSON-LD without surrounding script tags.');
        }
        if (!$data instanceof stdClass || !in_array($data->{'@context'} ?? null, ['https://schema.org', 'https://schema.org/'], true)) {
            throw new InvalidArgumentException('Use a JSON object with an HTTPS schema.org context.');
        }
        if (property_exists($data, '@graph') && array_diff(array_keys((array) $data), ['@context', '@graph'])) {
            throw new InvalidArgumentException('Put all typed entities inside @graph when you use a graph.');
        }
        $nodes = $data->{'@graph'} ?? [$data];
        if (!is_array($nodes) || !$nodes) {
            throw new InvalidArgumentException('Provide one or more typed schema nodes.');
        }
        $ids = [];
        $types = [];
        foreach ($nodes as $node) {
            if (!$node instanceof stdClass || empty($node->{'@type'})) {
                throw new InvalidArgumentException('Each top-level schema node needs an @type.');
            }
            $this->validateNode($node, $ids, $node === $data);
            foreach ((array) $node->{'@type'} as $type) {
                if (in_array($type, $types, true)) {
                    throw new InvalidArgumentException('Use one top-level node per schema type.');
                }
                $types[] = $type;
            }
        }
        return (array) $data;
    }

    private function validateNode(mixed $value, array &$ids, bool $root = false): void
    {
        if ($value instanceof stdClass) {
            if (!$root && property_exists($value, '@context')) {
                throw new InvalidArgumentException('Use one schema.org context at the top of the document.');
            }
            foreach ((array) ($value->{'@type'} ?? []) as $type) {
                if (!is_string($type) || !preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $type) ||
                    in_array($type, ['Organization', 'LocalBusiness', 'MedicalOrganization', 'MedicalClinic'], true)) {
                    throw new InvalidArgumentException('Use schema.org type names. Reference the existing organization by @id.');
                }
            }
            if (isset($value->{'@id'}) && count((array) $value) > 1) {
                $id = $value->{'@id'};
                if (!is_string($id) || isset($ids[$id]) || str_ends_with($id, '#organization')) {
                    throw new InvalidArgumentException('Use unique entity IDs and reference the site organization by @id only.');
                }
                $ids[$id] = true;
            }
        }
        if ($value instanceof stdClass || is_array($value)) {
            foreach ($value as $child) {
                $this->validateNode($child, $ids);
            }
        }
    }
}
