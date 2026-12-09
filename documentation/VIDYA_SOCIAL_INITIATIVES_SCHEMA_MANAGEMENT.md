# Social Initiative schema management

Open a Social Initiative in the admin panel and use **Structured Data / Schema Markup (JSON-LD)**. Paste a JSON object with the HTTPS schema.org context and a typed entity or an @graph. Leave the field empty to remove initiative-specific markup. Invalid JSON and conflicting entity definitions produce form errors. The textarea retains formatting for editing.

The public detail controller validates the saved data again. The layout encodes it with the existing JSON escaping flags and emits it only in the corresponding published detail page head. It retains the global Organization entity and rejects common duplicate organization types and redefinitions of its ID. Reference the global entity by @id when linking a publisher or provider. Drafts, archived items and preview-only slides have no public detail response.
