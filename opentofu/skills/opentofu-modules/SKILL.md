---
name: opentofu-modules
description: "How an OpenTofu module is shaped when Terragrunt units consume it: an explicit enable_ switch for every optional feature, flat inputs, defaults that take a stance, inputs checked when their feature is on, providers set by the unit, deletion protection as an input, docs generated from descriptions, generic building blocks with a few purpose modules built on them, and what makes a release major. Use when writing or changing a Terraform or OpenTofu module, adding a feature or an input to one, deciding whether something deserves a module of its own, or releasing modules."
---

# OpenTofu Modules

A module is a building block that a unit switches on by name: every optional feature is a switch the unit's reader can see, every switch has a stance, and the unit, not the module, decides where it builds.

## Core rules

1. **Every optional feature has its own `enable_<feature>` switch.** `enable_flow_logs = true`; never flow logs that come on because `flow_logs_destination_arn` was given, or a bucket that goes to another account because an account id was. *A unit reads as what it builds, without knowing which input implies what, and an input given early switches nothing on.* `create_<thing>` is kept for "make one, or bring your own" (`create_kms_key = false` with `kms_key_arn`). No switch turns off a whole module: a unit that shouldn't build anything is removed. On and off is `count = var.enable_x ? 1 : 0`, the form the community modules use, not OpenTofu's `lifecycle { enabled }`.
2. **A list of items needs no switch; a feature configured by a list does.** An empty `policy_statements`, `records` or `users` means none. A feature whose settings happen to be a list gets a switch, and the list is required while it's on: `enable_organization_pull` with `organization_pull_ids`. *A switch over a list of items only adds an "on, with nothing" state; a feature with no switch reads as off until someone fills its list.*
3. **Inputs are flat, prefixed with their feature.** `enable_flow_logs`, `flow_logs_destination_arn`, `flow_logs_format`, not `flow_logs = { enabled = true, destination_arn = … }`. Objects are kept for maps of repeated items (rules, users, statements) and for nested settings passed through to one provider block. *An attribute misspelt inside an object is dropped without a word, so `enabeld = false` leaves a feature that's on by default on. Terragrunt merges a unit's inputs over shared ones shallowly, so changing one attribute means repeating the object. And each flat input carries its own description and its own row in the docs.*
4. **Defaults take the best-practice stance.** Encryption on, public access blocked, deletion protection on, image tags immutable; a unit turns one off where it has a reason. Switches are `nullable = false`: on or off, never a third "leave it alone" state. *A module that's secure only when every unit remembers to ask isn't.*
5. **An input a feature needs is required while the feature is on, and only then.** A `validation` on the input, which can read the switch as well, and names both in its message. A `precondition` on the resource when the check needs a value read from the cloud. Never a `check` block, which only warns. *The plan stops at the input with the fix in the message, not at apply with the provider's error.*
6. **A module never configures a provider; the unit does.** A module that works in one account and region uses the default provider, and a unit that builds somewhere else points that provider there, assuming a role in the provider Terragrunt generates for it. A module that needs a second account at once (a trail here and its bucket in a log account; a certificate here and its validation records in the DNS account) declares the second in `configuration_aliases`, and the unit generates it. A second region in the same account needs no second provider: the AWS provider takes `region` on nearly every resource, so the module sets it there from an input named for what goes there (`certificate_region`, `us-east-1` by default for a CloudFront certificate). *Where a unit builds reads in the unit. The module takes no profiles or role ARNs, stays callable from another module, and leaves the shared tags to the provider's `default_tags`.*
7. **A module that holds data or evidence takes a `prevent_destroy` input, on by default:** buckets, keys, DNS zones, image registries. OpenTofu takes a variable there: `lifecycle { prevent_destroy = var.prevent_destroy }`. *A test bucket can still be torn down, an evidence bucket can't be by accident, and one rule covers both.*
8. **Generic building blocks first; a purpose module only when it passes three tests.** A building block is one kind of thing (a bucket, a network, a role, a queue), named for the thing, with every option behind a switch. A purpose module (`log-archive`; a bastion reached only through Session Manager) earns its place when all three hold:
   - it's a named concept, not "a bucket set up one way";
   - it carries knowledge every unit would otherwise repeat and could get wrong, such as each log service's delivery policy;
   - it fixes what defines it, so it has fewer switches than the building block: a log archive is always locked.

   It builds on the building block inside it, so a bucket is still only built one way. Any other purpose is a unit, or a Terragrunt include its units share. A module named for one use of a building block (`ci-push-role`) is neither. *A purpose that's a few settings stays visible in the units that set them; knowledge computed from each use lives once, in a module.*
9. **A module that wraps a community module adds something:** the house defaults, explicit switches over the community module's implied ones, or resources it lacks. Otherwise the unit sources the community module directly. *A wrapper that passes everything through is a second set of docs, a step behind upstream.*
10. **The unit names things; the provider tags them.** The unit passes each resource's full name (`name`, `bucket_name`); a module doesn't assemble names from context. The shared tags come from the provider's `default_tags`, and a module's `tags` input adds only extras. *The names and tags an assessor asks about read in the unit.*
11. **Every output is declared whether its feature is on or off:** null for a single value, empty for a collection, as `one(aws_flow_log.this[*].id)`. *A consumer reads one output name and checks for null, instead of an output that comes and goes with a switch.* A Terragrunt dependency reading a null output needs care ([known-issues.md](references/known-issues.md)).
12. **Docs come from the code.** Each input's and output's description is the source of truth, and terraform-docs writes the tables into the module's docs between its markers. A short hand-written section per feature says what it does and which inputs it needs, which no table shows. *Generated tables can't drift from the code; how the features fit together still needs words.*
13. **A change to what an existing caller builds is a major release, and the changelog names the module.** That's a new feature on by default, a changed default, an input or output removed or renamed, a resource replaced, or a higher minimum OpenTofu or provider version. A change that builds nothing new until a unit opts in is minor. Where one tag releases every module, one module's break makes the release major. *Each environment pins a version and reads the plan before raising it; a major says "read this plan closely", and the name says where.*

## Pattern

The module: a switch, its inputs, the check, the resource and its output.

```hcl
variable "enable_flow_logs" {
  description = "Send the network's flow logs to an S3 bucket."
  type        = bool
  default     = true
  nullable    = false
}

variable "flow_logs_destination_arn" {
  description = "ARN of the bucket, or bucket and prefix, that receives flow logs. Required when enable_flow_logs is true."
  type        = string
  default     = null

  validation {
    condition     = !var.enable_flow_logs || var.flow_logs_destination_arn != null
    error_message = "flow_logs_destination_arn is required when enable_flow_logs is true."
  }
}

resource "aws_flow_log" "this" {
  count = var.enable_flow_logs ? 1 : 0

  vpc_id               = aws_vpc.this.id
  log_destination_type = "s3"
  log_destination      = var.flow_logs_destination_arn
  traffic_type         = "ALL"
}

output "flow_log_id" {
  description = "ID of the flow log, or null when enable_flow_logs is false."
  value       = one(aws_flow_log.this[*].id)
}
```

A unit that builds in another account: the module is unchanged, and the unit's provider says where.

```hcl
# In place of the shared provider: a file of its own, which every other unit includes and this one doesn't.
generate "provider" {
  path      = "provider.tf"
  if_exists = "overwrite_terragrunt"
  contents  = <<EOF
provider "aws" {
  region              = "eu-west-1"
  allowed_account_ids = ["222222222222"]
  assume_role {
    role_arn = "arn:aws:iam::222222222222:role/infra-deploy"
  }
}
EOF
}

inputs = {
  name           = "archive-logs"
  retention_days = 365
}
```

## Decision table

| You're adding | Do this |
|---|---|
| a feature some units want | an `enable_<feature>` switch, its default set by best practice |
| a feature's settings | flat `<feature>_*` inputs, required while it's on |
| repeated items: rules, users, records | a map of objects keyed by name; empty means none |
| a thing a unit may already have | `create_<thing>` with `<thing>_arn` |
| a second account | `configuration_aliases`; the unit generates it |
| a second region, same account | `region` on the resource, from a `<thing>_region` input |
| a resource that holds data | a `prevent_destroy` input, on by default |
| a purpose that's a few settings | a unit, or a shared Terragrunt include |
| a purpose that carries knowledge | a purpose module on the building block (rule 8) |

## Anti-patterns

- ❌ `enable_flow_log = var.flow_logs_destination_arn != null` → an `enable_flow_logs` switch and a validation on the ARN.
- ❌ `object_lock_enabled = var.retention != null` → `enable_object_lock`, with the retention period as its own inputs.
- ❌ `provider "aws" { alias = "target" … }` in the module, with `aws_profile` and `assume_role_arn` inputs → the unit's provider, or `configuration_aliases` for a second account.
- ❌ `versioning_enabled = null` meaning "leave it as it is" → a `bool` with `nullable = false`.
- ❌ `flow_logs = { enabled = true, destination_arn = … }` → flat `enable_flow_logs` and `flow_logs_destination_arn`.
- ❌ a `check` block for an input a feature needs → a `validation`, or a `precondition`.
- ❌ `lifecycle { prevent_destroy = true }` in one bucket module and nothing in its sibling → a `prevent_destroy` input in both.
- ❌ a `ci-push-role` module, named for one use of the role module → the role module's inputs in the unit.
- ❌ a wrapper that passes every input of its community module through → source the community module from the unit.
- ❌ an inputs table written by hand → terraform-docs, from the descriptions.

## References

- **[known-issues.md](references/known-issues.md)** — read when a Terragrunt dependency reads a module's output that can be null.
