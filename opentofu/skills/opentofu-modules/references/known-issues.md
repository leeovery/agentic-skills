# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's pinned versions before relying on it; drop it once it no longer holds.

## A null output is missing from a Terragrunt dependency's outputs

- **Seen:** OpenTofu 1.13.14, Terragrunt 1.2.4, 2026-12-29
- **What happens:** OpenTofu leaves an output whose value is null out of the state, and Terragrunt builds `dependency.<name>.outputs` from the state. A unit that reads an output of a switched-off feature, such as `dependency.network.outputs.flow_log_id` with `enable_flow_logs = false`, fails with an unsupported attribute error rather than getting null. An output that's an empty list or map is still there.
- **Affects:** rule 11. A unit reading an output that can be null reads it as `try(dependency.network.outputs.flow_log_id, null)`, and its `mock_outputs` leave that output out, as the real outputs will.
- **Fixed when:** `tofu output -json` lists a null output with a null value.
