# Changelog

All notable changes to `jardis/dev-skills` are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); the project uses [Semantic Versioning](https://semver.org/).

## [1.58.0] - 2026-12-27

### Changed
- The skills on generated code describe its new form: no class is `final`, inner members are `protected`, a closure is fetched first and called in the next statement. Touches `generated-code-extend`, `generated-code-recipes`, `generated-code-request-path`, `generated-code-workflow-api`, `foundation-testing` and `design-model-capabilities`.
- `generated-code-versioning`: a versioned build writes a `v{N}/` frame that extends its predecessor (the highest lower version, else the baseline) and holds only `__invoke` calling the parent; only the changed step is overridden. A hand-written version of a hermetic class with a `private` member of the same name ends in a PHP fatal error.
- `generated-code-wire-transport`: `Api/{Domain}/routes.php` only hands on, each bounded context has its own route table and each route its own class. The project must autoload `Api\`.
- `generated-code-recipes`: a node body with several open places binds the throw once as `$open`, one line per field.

## [1.57.0] - 2026-12-26

### Changed
- The first two stages of an undertaking have new names: stage 0 is the analysis (was: concept), stage 1 the concept (was: PRD). Skill names, file names (`PRD.md`, `UNDERSTANDING.md`, `KONZEPT.html`), the phase keys `concept` and `prd` in the progress head and the heading `## Solution` stay. Named so in the process skills, `start-orientation`, `design-model-capabilities`, the router, the README and the overview pages.
- `process-write-plan` cuts the confirmed PRD into tasks itself: one stage per task, one to about ten, accepted by the human with the plan.

### Removed
- The understanding sheet no longer carries the section `## Tasks` (`process-concept`, `templates/UNDERSTANDING.md`). Existing sheets with `## Tasks` stay valid: the plan takes those tasks over as before.

## [1.56.0] - 2026-12-26

### Added
- Skill `design-domain-cut` (profile `jardis`, zone `pre`): which subdomain and bounded context owns a change, where boundaries run, how contexts and external systems talk, and how aggregates are cut, before a schema exists. It covers a feature or a bug in short form and the cut of a new application, names the result to write down and what only the human decides (`reference/boundaries.md`, `reference/relationships.md`, `reference/aggregates.md`).
- `start-orientation`: the domain cut is step 0 of the lifecycle, and the routing table points to `design-domain-cut`.
- `process-write-prd`: the solution part gains the lines `Boundaries` and `Relationships`; `BC` names the rule or data that makes it the owner.

### Changed
- `process-concept`, `process-write-prd`, `process-choose-tier`: in a Jardis project, settle first which bounded context, aggregate and rule own a change; a new or moved bounded-context boundary is a tier-3 criterion.
- `process-concept`, `design-model-capabilities`: the capability table carries the column "BC · aggregate"; its example moved to `reference/capability-table-example.md`. `## Cause` of a bug answers whether the faulty place should have the job at all.
- `foundation-testing`, `foundation-working-principles`: before a fix, ask whether the place should have the job; code that duplicates another owner is removed instead of repaired.
- `foundation-architecture`: the boundaries of bounded contexts and aggregates are binding; only the tactical style is free.
- `process-review-board`: the strategic DDD role is mandatory for a new application or bounded context and also checks data ownership, relationships and boundary variants; the tactical DDD role reviews the PRD, and the plan only if it changes the cut.
- `open-question-gate`, `process-run-stage`: context boundaries, data ownership, doors to the outside, rule timing and quantities that decide the cut are never delegated; a general permission to go on alone does not cover them.
- `design-draft-schema`, `design-headless-mcp`: schema and aggregate root follow from the decided cut, not the other way round. Foreign keys link parent and child inside an aggregate; a reference to another aggregate is by default a plain business-key column, to another bounded context never a foreign key.
- Every reference leaf is at most 16 KB (one named exception, `design-model-capabilities/reference/process.md`), so a question costs at most the index (12 KB) plus one leaf. `generated-code-extend`, `generated-code-recipes`, `design-model-capabilities` and `start-orientation` are split; `generated-code-extend/reference/process-and-bc-facade.md` went into `process-class-table.md` and `generated-class-table.md`.
- Facts that stood in several skills now stand once: hand-code places in `generated-code-extend` section 10, failure forms in `generated-code-workflow-api/reference/answer-and-failure-forms.md`, the success answer of a process in `generated-code-recipes/reference/process-answer.md`, the effect of aggregate markers, doors and closures in `design-model-capabilities`; `design-headless-mcp` keeps the input form.
- `make validate-skills` fails when a leaf exceeds 16,384 bytes and when a skill text points to a leaf or bundle skill that does not exist (`CheckSkillReferences`).
- `design-model-capabilities`: the number of tables is no criterion for splitting an aggregate; an existence closure works only within the own bounded context.

### Fixed
- Rule V6 in `generated-code-extend`, `generated-code-request-path` and `generated-code-recipes`: a process node reaches a foreign bounded context through a Domain Service, an event-handler body calls its doors directly.
- `generated-code-extend`: the event handler, not a listener in `App/**`, keeps the key figures of another bounded context current; aggregate structure and invariants point to `design-domain-cut`.
- A 500 answers with empty `data` and empty `errors`, the cause is in the log; the Create door answers 201; date values leave as `Y-m-d`; blanks only count as empty; a process answer is cut per outcome at the facade.
- `design-model-capabilities`, `design-headless-mcp`: conditions of `V-CALC-1`, `V-TENANT-2`, `V-TENANT-4`, `V-ACCESS-3` and `V-DOOR-2`; the closure kind `service` is bound nowhere; the form of a closure catalog entry and binding is given with an example.

## [1.55.0] - 2026-12-22

### Added
- The understanding sheet carries the section `## Tasks` right after `## Acceptance criteria`: the technical tasks in the order in which they are built, one to about ten, accepted by the human with the sheet (`process-concept`, `templates/UNDERSTANDING.md`).
- `process-concept` says what happens when a ticket touches several bounded contexts: one undertaking per context, each with the same ticket, proposed to the human.
- `process-write-plan` names the form of a stage added after the release: at the end of the plan, numbered on, heading with the mark `(Addendum)`.

### Changed
- `process-write-plan` works out exactly the tasks of the sheet as stages (order and title); a plan that differs gives the reason in one sentence at its start. Without the section `## Tasks` it cuts the stages itself, as before.
- When the work goes into the main line is up to whoever releases it, with each stage or once with the delivery; in the Jardis studio Jardis does it (`process-run-stage` step 9, `process-close` section 6). The acceptance gate starts once every stage is released (`process-verify`).

## [1.54.6] - 2026-12-21

### Fixed
- Deleting or renaming an aggregate also covers its closures, and imports in hand code follow the rename (`design-headless-mcp`, `generated-code-extend`).

## [1.54.5] - 2026-12-18

### Changed
- Alias per object in the aggregate: one table may back several objects of an aggregate, also twice under the same parent, each under its own name (alias = entity key); the same name at two places is always refused (`design-model-capabilities` `reference/aggregate-settings.md`).
- `design-headless-mcp` describes a node's `entityKey` on `save_aggregate` as its alias, the refusals (`save_aggregate` parks a draft, `write_definitions` answers 422 `VALIDATION`) and the fixed alias after the first save (`aliasFixed`) (`reference/workflow-aggregate-save.md`).

## [1.54.4] - 2026-12-12

### Changed
- Calculation at the column: a `computed` entry may name a value Closure in its long form `{"column", "closure"}`; it runs in every write command of the aggregate except the removal of the root, right before persisting (`design-model-capabilities` `reference/aggregate-settings.md`, `generated-code-extend` `reference/customization-and-places.md`).
- `generated-code-request-path` names the station `compute` between apply and `persist` (`reference/station-4-execution.md`).
- `design-headless-mcp` describes `computedBy` on `save_aggregate`, the load echo `computeFit` and the Closure load door field `aggregatePositions` (`reference/workflow-aggregate-save.md`).

## [1.54.3] - 2026-12-10

### Changed
- `design-headless-mcp` names the Resource template `jardis://studios/{name}/changes`: what one studio changed in the model since the fork of its branch, with the answer shape, the counting rule and the error codes (`reference/surface-tools-resources.md`).
- `design-headless-mcp` describes the Resource template `jardis://process-node-work/{domain}/{subdomain}/{bc}/{name}/{node}`, the list of what the body of a process node may use (`reference/workflow-process-modelling.md`).
- `docs/SKILL-FORMAT.md` states the line-length and byte caps that `make validate-skills` checks for `SKILL.md` and the leaves under `reference/`.
- Overview pages: the line about the knowledge pool pointer in `AGENTS.md` is quoted in its English wording.
- Dev tooling: the `composer/composer` dev pin moves from 2.10.3 to 2.11.4, because security advisories on Packagist block 2.10.3 (and 2.11.0 to 2.11.3) at install time.

## [1.52.3] - 2026-11-26

### Changed
- When the human explicitly instructs another way than model, generate, program, the assistant still follows, but first says once, clearly, that the way departs from the model way, and notes the departure in the code or in the project so that it can be found later. The same in every project, also in projects of Jardis itself. Full rule in `generated-code-extend` (`reference/ablage.md`); short forms in `foundation-working-principles`, `design-model-capabilities` and `start-orientation`.
- One rule for `new` in a stub body: only exceptions and built-in PHP value classes (`DateTimeImmutable`, `DateTime`); every project class, package object and third-party library comes through `handle()` (V2 in `generated-code-extend`). `generated-code-request-path` (station 3), `foundation-php` and `foundation-architecture` now say the same; the examples for a call node, a read node, an External-Call Service, a computed-field node and the routing of a sub-process answer use `handle()` instead of `new`.
- A foreign bounded context of the same domain is reached only from a Domain Service (the Cross-BC call), never directly from a node body; the node calls the Service through `handle()`. Changed in V6 of `generated-code-extend` and in the troubleshooting table of `generated-code-recipes`.

### Added
- No infrastructure in the domain: a stub reaches technology only through the kernel, the packages or a Domain Service. One sentence, in `generated-code-extend` section 10 (`reference/ablage.md`).

## [1.52.2] - 2026-11-26

### Changed
- The way in every Jardis project is model, generate, program; there is no other. This replaces the v1.52.1 rule that an app may write own code beyond the stubs: hand code stands only at the stub places and `App/**`, generated code is never changed, and "no helper or base classes" is back. What fits no stub is added to the model first, then the project is rebuilt and the new stubs are filled.
- If nothing carries a need after that, the assistant stops and tells the human in the project what is missing and builds nothing of its own beside it. If the human explicitly instructs another way, the assistant follows the instruction; the responsibility is theirs. The rule is the same for app projects and for projects of Jardis itself; only when working on Jardis itself is the missing capability additionally built in the package or generator. There is still no duty to report a gap as an issue.
- `generated-code-extend` section 10 states what a build deletes as a warning, not as an invitation to create own directories. Updated in the router and in `start-orientation`, `generated-code-extend`, `generated-code-request-path`, `foundation-working-principles`, `design-model-capabilities`, `process-write-prd` and `packages-find-existing`.

### Added
- The question of the cut before a gap is declared (which building block carries it: a bounded context of its own, aggregate, process, query, closure) in `design-model-capabilities` and `generated-code-extend`.
- Decision-tree rows in `generated-code-extend` and capability-table rows in `design-model-capabilities` for key figures (a bounded context of its own), a file format as the answer (delivery code in `App/**`) and a third-party library or a system without HTTP (Domain Service, library object from the kernel container).

## [1.52.1] - 2026-11-26

### Fixed
- App development is not restricted to the stub places: use the generated frame, the stubs and the packages first; when that is not enough, write own code that follows DDD and the architecture of the application (no infrastructure in the domain, data access through a Query and a Repository, never SQL directly in the code) and never changes a generated file. The duty to report a gap as an issue and to wait for its delivery is gone from the router and from `start-orientation`, `generated-code-extend`, `generated-code-request-path`, `foundation-working-principles`, `design-model-capabilities`, `process-write-prd` and `packages-find-existing`.
- `generated-code-extend` section 10 names where own files survive a build and where a build or a rename removes them.

## [1.52.0] - 2026-11-25

### Added
- `validate-skills` check `size`: no line longer than 2,000 characters in `SKILL.md` and reference leaves; `SKILL.md` at most 12,288 bytes once it has reference leaves (30,720 without); each leaf at most 30,720 bytes.

### Changed
- `design-model-capabilities`, `generated-code-wire-transport` and `generated-code-workflow-api` are split into an index plus flat `reference/` leaves; three oversized leaves of `generated-code-extend` and `design-headless-mcp` are split by topic. Content is unchanged by the splits. After a context compaction an assistant keeps only the first 5,000 tokens of a skill, so the tail of the former single files was lost.
- Router and skills agree: no interim code outside the stub bodies. The edit ban names the places that survive a build; Rule and Event node bodies and `App/middleware.php` are regenerated and are not hand-code places.
- `foundation-patterns` no longer recommends value-object classes or a decorator via `v{N}` for generated code.
- Process right strings state that every segment starts lower-case (`sales.process:placeOrder`); child commands are `Add{Singular}` / `Remove{Singular}`.
- Package versions, `.env` location, build command and `process-close` behaviour follow the builder and package sources; examples carry their `use` lines; a complete query example with `like`, `match` and `param`.
- No line exceeds 2,000 characters; six descriptions tightened; German remnants translated; the git skills state up front that they run only on explicit user request.

### Removed
- Three empty `archiv.md` leaves and references to files that are not shipped.

## [1.51.0] - 2026-11-25

### Changed
- Skill `design-model-capabilities`: new row for the `access` statement (protection is the rule, `everyone` releases, inheriting through `{owner, via}`); `{user: true}` as a condition value and the "my records" query; the capped total; `chain` and `on.and` in the query settings.
- Skill `design-headless-mcp`: `save_aggregate` `access` (protection follows the root table, the refused old form `own`, the access-type list in the domain manifest); the access statement of a process (`V-PROC-ACCESS-1..4`) and sharing as a node call (`V-PROC-ACCESS-5/6`); the rows of door kind `access` in `Doors.json`; the project settings `groupLookup`, `groupDoors` and `backfillPrelude`; value list `origin: "rights"`; `chain` and `on.and` through the MCP tools with the `jardissupport/dbquery` minimum versions.
- Skill `start-orientation`: "Importing Access" lists the groups, suspension, roles and the backfill process of the blueprint and its stances; the owner rules (only an owner touches an owner, the last active owner stays).
- Skill `generated-code-wire-transport`: group middleware for per-record sight (`jardiscore/app` >= 3.5, `jardissupport/contracts` >= 2.22), the directory built from read doors, the share and unshare routes, and the `access:backfill` command.
- Skill `generated-code-extend`: the non-contract DTO fields `groups` and `accessEntries` and the access question on write doors; `aclStore()` at the Context seam and no connection in a body; the access doors in the places table.
- Skill `generated-code-workflow-api`: the process input fields `groups`, `accessEntries` and `shareTargets`; the generated `Share{Agg}` node and its refusals.
- Skill `generated-code-recipes`: troubleshooting rows for 403 `forbidden`, `V-PROC-ACCESS-5/6` and `BackfillUnresolved`; the lazy total of a list; sharing is not a Cross-BC call.
- Skill `generated-code-request-path`: the reliance list and stations 1, 4 and 5 describe the groups of the session, the sight at the root and the lazy total.
- Skill `foundation-testing`: the 403 `forbidden` of a protected record among the typed answers.
- Skill `packages-find-existing`: `jardissupport/acl` added to the catalog.
- Skill `design-headless-mcp`: the answer of `build_domain` is a head of fixed size (counts, `failedTotal`, the first ten blocked elements, `findingsByRule`, `logResourceUri`, `findingsResourceUri`) plus a findings file next to the log with the complete lists, read through `jardis://mcp-log/{name}`; `build` and `build_process` keep their lists. A standing note without need to act (`V-XBC-404-BOUNDARY`, `V-SUBPROC-400-BOUNDARY`) is one line per process with the number of its nodes, one line per domain list over several processes, and a domain run reports it only as a finding.

## [1.50.0] - 2026-11-14

### Changed
- Skill `generated-code-recipes`: Recipe 2 covers a call to another system, read or write, also another Jardis domain, through an External-Call node (kernel `http()`, `DecodeAnswer`, `MapExternalResponse`, the refusals listed in `rejects[]`, two ways of failure, what the call does not give you); new Recipe 2a, mail from a hand body through the kernel `mail()`; the navigation rows name another domain as Recipe 2 and the own domain for the Cross-BC-Call node.
- Skill `generated-code-extend`: V6 and V9 and the Service row of the places table name the boundary: a foreign BC of the own domain is reached through its doors, another domain only over HTTP through an External-Call node; the External-Call stub lands under `{BC}/Service/` and has no `level` field.
- Skill `generated-code-request-path`: the reliance list and station 4 speak of a foreign BC of the own domain; the External-Call row names the Service, the kernel `http()`, `DecodeAnswer` and `MapExternalResponse`.
- Skill `generated-code-workflow-api`: now describes `workflow` 5.3 and `response` 4.3; new paragraph on the External-Call node, where `ExternalFailureException` ends in a 500 at the door.

## [1.49.0] - 2026-11-11

### Changed
- Skill `generated-code-request-path`: `V-PROC-DUPCHECK` and `V-PROC-READ-UNDECLARED` are warnings; no text says anything about a later version, and a warning of these rules does not stop the build; the paging range, the tenant and user claims, the filter limit and the double run of a Rule are stated as the generated code behaves; a gap the model cannot express may be covered once by hand at a place of the table, the same kind a second time is parked; the heading "Reliance list" is the one every generated stub with a hand body names in its header.
- Skill `design-headless-mcp`: which refusals carry every blocker of a run and which one blocker plus the names of the first failing gate; status and `location` and `hint` of the envelope; `build_domain` builds every element whose gates pass and lists each blocked one in `failed[]`; `validate_definitions_all` keeps its own rows next to the finding form.
- Skill `generated-code-recipes`: the troubleshooting rows for `V-PROC-DUPCHECK` and `V-PROC-READ-UNDECLARED` state the checked fields and the declarable read ways as built.
- Skill `generated-code-extend`: a gap covered by hand at a place of the table is counted once by its kind, the same kind a second time is parked; a substitute outside the table stays a violation.
- Skill `design-model-capabilities`: the `tenant` / `user` markers answer 400 `unknown` in a body except where the key is tolerated and dropped.

## [1.48.0] - 2026-11-10

### Changed
- Skill `generated-code-workflow-api`: new node kind "Read node, one aggregate by its key" (§5) with the body form (read base through `context(Get{Agg}By{Key}Handler, ...)`, a key without a record is the node's own 404, `MapResponseInto` into `{Agg}Response`), its model side (`reads` on the read base, `gives: aggregate`) and the reason a declared query is the wrong means there; a row for the read base in the node body table (§4); the markers `tenant` / `user` are handed on unchanged.
- Skill `generated-code-request-path`: the order of means names the read base for one aggregate whose key is at hand; `reference/station-4-execution.md` states that the read base is the one way an aggregate is filled, lists the read of one aggregate among the node forms and rules out the first row of a list query in its place.

## [1.47.0] - 2026-11-09

### Changed
- Skill `generated-code-request-path`: new section "Findings that point here" for the two model warnings `V-PROC-DUPCHECK` (a hand node with `rejects` 400 checks an input field itself) and `V-PROC-READ-UNDECLARED` (a hand body reads a query the model does not declare); signs 1 and 5 of "Signs of a superfluous node" name them; the input gate of a process is a `{Domain}Context` that resolves command validators through `$this->handle(...)` (`reference/station-3-handler.md`).
- Skill `design-headless-mcp`: one finding form at every door (`{ruleId, severity, process, nodeId, file, line?, subject, message, hint}`, severity word `warning`), the complete list of a run in `details.findings[]`, `findings` on `build` / `build_process` / `build_domain` / `validate_process` / `save_process`, the V1 fields on the rows of `validate_definitions_all`; subdomain classification is a closed set (`create_subdomain` / `update_subdomain_manifest` refuse another value, `null` clears it); a model with `V-RIGHT-1..2` blockers answers 422, `V-RIGHT-3` (a catalog right no role literal covers) is a build warning.
- Skill `design-model-capabilities`: subdomain classification as a closed set; `reads[]` takes the read base of an own-BC aggregate (`{agg}ById`, `{agg}By{Key}`, ...) besides a declared query and is held against the body by `V-PROC-READ-UNDECLARED`; `V-PROC-DUPCHECK` at `rejects`; a Rule node whose subject cannot be loaded answers 404 in guard and decision mode.
- Skill `generated-code-extend`: places table row "Read data from a hand body" (`reads`, `V-PROC-READ-UNDECLARED`) in `reference/customization-and-places.md`; a Rule node answers 404 (not 422) when its subject is not found (`reference/ddd-positioning-and-layout.md`).
- Skill `generated-code-recipes`: troubleshooting rows for `V-PROC-DUPCHECK` and `V-PROC-READ-UNDECLARED` (`reference/troubleshooting.md`).

## [1.46.0] - 2026-11-09

### Added
- Skill `generated-code-request-path` (profile `jardis`): the fixed path of a request through generated code (request, DTO, handler, execution, return), what each station already guarantees, the reliance list and the order of means (the bundle has 35 skills, `core` stays at 25), before a process node body, Closure or Domain Service is written.

### Changed
- Skills `design-headless-mcp` and `generated-code-extend` list `generated-code-request-path` as a prerequisite; `start-orientation` carries a lookup row for it.
- Skill `generated-code-recipes` (`reference/response-shapes-and-bulk-read.md`, rule `V-PROC-ANSWER-1`): the proof "same record" knows a dominating root create (Builder L4-K9). At most one writer may create the root; it lies on every success path and before every other writer, and its root key comes from the process input at the same place as the key of every loader (a key the server generates or the model manages, a create inside a sub-process, two creates, or a create with only child adds stay `list: true`). The answer reads the reference from the create.
- Skill texts aligned with the generated code (list read as `ReadResult`, filter and query DTOs built through `$this->handle(...)` or by their real class name, input gate, double-bind warning, node and rule fields that reach a stub):
  - `design-model-capabilities`: query parameter type `decimal`, the process input type vocabulary, V-RULE-NODE-DOUBLE-BIND as a warning, `purpose`/`acceptanceCriteria` reach no stub, Rule read pattern.
  - `generated-code-extend`: `<agg>List` answers a `ReadResult`, bulk-read and unique-key examples name the real query class, the input gate checks by field type and `accepts:`, Rule stub read pattern, a node does not repeat validator and FieldMap.
  - `generated-code-recipes`: list shape and bulk-read recipe on `ReadResult`, Rule and cross-BC read examples through `$this->handle(...)`, double-bind and input-gate troubleshooting rows, numeric bounds are no model setting.
  - `generated-code-workflow-api`: node read example builds its filter through `$this->handle(...)`.
  - `generated-code-wire-transport`: list read answers a `ReadResult` that the route wraps, query DTO by its real class name.

## [1.45.7] - 2026-11-07

### Changed
- Skill `generated-code-recipes` (`reference/response-shapes-and-bulk-read.md`, rule `V-PROC-ANSWER-1`): a reference field of an end node is also a single field when all writers provably write the same record (every writer loads a record of the aggregate, the root key of every writer comes from the same input place of the process: the flat input field or the property of the one `accepts` field, also into a sub-process; at least one writer works on an existing record; one writer lies on every success path). What is not provable stays `list: true`. Builder Klasse C (2026-11-06, V2 2026-11-07).

## [1.45.6] - 2026-11-07

### Changed
- Skills `design-model-capabilities`, `generated-code-extend` (`reference/ablage.md`, `reference/ddd-positioning-and-layout.md`), `generated-code-recipes` (`reference/subprocess-and-cross-bc.md`) and `generated-code-wire-transport`: the Update doors follow the patch contract (Builder K15). `Update{Root}` and `Update{Kind}` take `{Cmd}Patch` (`JardisSupport\Contract\Data\Absent`, `contracts` ≥ 2.18): only the address fields are required, a field not delivered stays unchanged and is skipped by the validator, an explicit `null` clears a nullable field and is 400 on a non-nullable one; the UPDATE carries only delivered fields. `Set{…}` stays a full command. The hermetic tree lists `Command/{Cmd}Patch.php`, `Command/Handler/Action/Resolve{Cmd}.php` and `Find{Cmd}Target.php` as generated classes without a dev body. The cross-BC recipe names the address and the changed field only, it no longer copies the current state into the command.

## [1.45.5] - 2026-11-04

### Changed
- Skills `generated-code-extend`, `generated-code-recipes` and `design-headless-mcp` are knowledge trees: `SKILL.md` is a short index (frontmatter, Triggers, mandatory rules, a navigation table with one question per leaf, citation targets `§N`), the full text lives unchanged in `reference/*.md` (≤ 40 KB per leaf). No sentence was rewritten; `### N.` section titles stay as leaf headings, so `<skill> §N` citations keep resolving. The hand-code table (`generated-code-extend` §10) is `reference/ablage.md`.

## [1.45.3] - 2026-11-03

### Changed
- Skills `generated-code-workflow-api` and `generated-code-extend` (V12): the outer projection of the process facade `{BC}Process::{name}()` is `ProjectOutcome` with one `OutcomeForm` per outcome (built on `ReshapeAnswer` / `ProjectAnswerRows`), not `ProjectAnswer`. The command doors (`{BC}::{command}()`, `routes.php`, OpenAPI, cross-BC) keep `ProjectAnswer` onto `{Command}Response`; the process door is named on its own.

## [1.45.2] - 2026-11-03

### Changed
- Skills `generated-code-recipes`, `design-headless-mcp` and `foundation-testing`: texts on the process answer follow the outcome contract. The process facade `{BC}Process::{name}()` projects the answer with `ProjectOutcome` and one `OutcomeForm` per outcome (not one form per end node: the same `gives.name` is one form); the `answers` of a process door in the door list are one form per outcome, `outcome` = `gives.name`. A `nothing` end node is written `{"kind": "nothing", "name": "..."}` (`name` is mandatory at every end node, `V-PROC-GIVES-1`). The OpenAPI states one outcome as `$ref` on its component `{BC}{Process}{Outcome}` and several as `oneOf` plus `discriminator` on `@outcome` (the sentence "one distinct form is an object schema" is gone). The envelope mapper is `TransformResponse` of `jardissupport/response` (no generated `DomainResponseTransformer`). The test example of a process answer asserts `@type` = process name and `@outcome` = the `gives.name` of the end node that ran.

## [1.45.1] - 2026-11-03

### Changed
- Skills `generated-code-workflow-api`, `generated-code-recipes`, `generated-code-wire-transport` and `foundation-testing`: the process answer names `@outcome` everywhere, also at an end node that gives `nothing` — `data` then carries `@type` and `@outcome` only (`{"@type":"<processName>","@outcome":"<gives.name>"}`), and the `@type` of a process answer is always the process name. The wire example of a process answer carries `@outcome`.

## [1.45.0] - 2026-11-03

### Changed
- Skills on the "Ergebnis-Feld" (outcome field) of the Builder: every process answer carries `@outcome` behind `@type` (`@type` stays the process name) — the `gives.name` of the end node that ran, word for word, always, also with exactly one end node, also with `gives: nothing` (`{"@type":"<processName>","@outcome":"<gives.name>"}`). `gives.name` is mandatory at every end node (`V-PROC-GIVES-1`) and is the free outcome name (`V-PROC-OUTCOME-2`: `^[a-z][A-Za-z0-9]*$`, at most 64 characters); two end nodes may carry the same name only with an identical inner form (`V-PROC-OUTCOME-1`, replaces `V-PROC-ANSWER-4`; the answer rules are now `V-PROC-ANSWER-1…3, 5, 6`). The OpenAPI states several outcomes as `oneOf` plus `discriminator` (`propertyName: '@outcome'`, `mapping`), one named component per outcome, one outcome as `$ref` (formerly `anyOf`, forms told apart by the presence of fields). The door declares `answerFrom([Node::class => 'outcome', …])` (`workflow` 5.2, `MarkOutcome`), the facade `{BC}Process::{name}()` cuts the answer per outcome with `ProjectOutcome` and one `OutcomeForm` each (`response` 4.2); a missing `@outcome`, or one the facade has no form for, is a 500. The union is open: a new outcome is additive, an unknown `@outcome` is the error branch of the client, renaming or removing an outcome is a contract break like a field rename. Texts follow in `design-headless-mcp`, `design-model-capabilities`, `generated-code-recipes` (Recipe 6, troubleshooting), `generated-code-workflow-api` (§3, §7, with a two-outcome example on the wire), `generated-code-extend`, `generated-code-wire-transport`.

### Breaking Changes
1. **An end node without `gives.name` is a blocker (`V-PROC-GIVES-1`, `V-PROC-OUTCOME-2`).** Before: the name of an end node was optional (`nothing`) or the key of the command answer (`identifier`). After: every end node names its outcome. Migration: give each end node a `gives.name` of the form `^[a-z][A-Za-z0-9]*$`; two end nodes with the same name need an identical inner form (`V-PROC-OUTCOME-1`).
2. **The process answer carries `@outcome`.** Before: `data` held `@type` plus the fields of the end node. After: `data` holds `@type`, `@outcome`, then the fields. Migration: a client that read the `data` of a process answer strictly (closed object, exact key set) accepts `@outcome`; a client that told the exits apart by the presence of fields switches on `@outcome` instead.
3. **`anyOf` becomes `oneOf` + `discriminator`.** Before: several distinct forms of a process were `anyOf` in the OpenAPI. After: `oneOf` with `discriminator` on `@outcome` and a `mapping`, one named component `{BC}{Process}{Outcome}` per outcome; one outcome is a `$ref`. Migration: regenerate the client from the new `openapi.yaml`; an unknown `@outcome` is the error branch of the client.
4. **Minimum package versions: `workflow` ^5.2, `response` ^4.2.** Before: `workflow` 5.1, `response` 4.1 (`answerFrom([Node::class, …])`, `ProjectAnswer` at the process facade). After: `answerFrom([Node::class => 'outcome', …])` and `ProjectOutcome`/`OutcomeForm`; the list form without names is the 5.1 form and mixing both throws `ConstructionException`. Migration: raise both constraints, rebuild the domain with the Builder of this release.

## [1.44.1] - 2026-11-01

### Changed
- Skills `design-model-capabilities` and `design-headless-mcp`: the warning `V-DOOR-2` is gone. A `ref` field of a process answer is left out of the outer form where its aggregate has no read door in the reader's world (neighbour BC: stance `domain` or wider, HTTP: `outside` or wider); inside it stays. No blocker, no warning.

## [1.44.0] - 2026-11-01

### Changed
- Skills on "Antwort je Ausgang" (answer per exit) of the Builder: the answer of a process is the `gives` of the end node that ran, one form per exit. An end node is every node with a terminal edge on a non-failure status; a field of a `gives: value` carries optional `ref` (reference to an aggregate root the process wrote, own `<Agg>` or foreign `<Subdomain>.<BC>.<Agg>`) and `list`; the door builds the answer with ONE `answerFrom([...])` entry listing all end nodes. Rules `V-PROC-ANSWER-1…6` (reference duty, "writes" from the call target, valid `ref`, unambiguous forms, object form, at least one end node) and `V-PROC-GIVES-1…4` replace `V-PROC-END-*`. Outside the owner a `ref` field is left out when its aggregate has no read door in the reader's world (neighbour BC: stance `domain` or wider, HTTP: `outside` or wider). The door list carries `answers` at process doors and `key` at read doors; the OpenAPI states several distinct forms as `anyOf`. Texts follow in `design-headless-mcp` (success answer), `generated-code-recipes` (description, events, Process row of Recipe 6, "The success answer", custom field, Rule inputs, troubleshooting), `design-model-capabilities` (rows `gives`, end node), `generated-code-workflow-api` (§3, §5, §7), `generated-code-extend`, `generated-code-wire-transport`, `foundation-testing`.

### Breaking Changes
1. **`end` on the process fails the load (CUT1).** Before: the process declared its answer with `end: {kind: identifier}` or `end: {kind: fields, fields: [...]}` (Process Designer: Ende-Panel; blockers `V-PROC-END-1…5`). After: the answer stands at the end node as its `gives` (`gives: {kind: identifier}`, `gives: {kind: value, fields: [...]}`, `gives: {kind: nothing}`); MCP `save_process` refuses `end` with the CUT1 envelope and a hint naming the replacement. Migration: move the declared answer to the `gives` of the node that ends the run; every aggregate a writer on the success path writes needs a `ref` field at the end node (`V-PROC-ANSWER-1`).

## [1.43.0] - 2026-10-29

### Changed
- Skills on the process picture (Prozess-Bild) of the Builder: a process answers what its model names. Every node declares `gives` (aggregate, identifier, value, nothing), the process declares `end` (identifier or fields); the generated process is one door class `{Name}Handler` (the graph is its private `definition()` ending in `answerFrom`), the typed run view `{Name}Context` (one getter per node) and one `final readonly` class per object value. Texts follow in `generated-code-workflow-api` (§1, §3, §4, §6, §7), `generated-code-extend` (process rows, §10 table, example node body), `generated-code-recipes` (Recipe 6 "The success answer", node reads, troubleshooting), `design-headless-mcp`, `design-model-capabilities` (rows `gives`, `end`), `generated-code-wire-transport`, `foundation-testing`.

### Breaking Changes
1. **`response` / `successOutput` / `answer` fail the load (CUT1).** Before: a node `response: [...]`, a process `successOutput: {fields}` and `answer: merged` shaped the answer. After: the node names what it hands out with `gives: {kind, name, …}`, the process names its answer with `end: {kind: identifier}` or `end: {kind: fields, fields: [...]}`; a process without `end` is a blocker, MCP `save_process` refuses the old keys with the CUT1 envelope (`update_process_metadata` refuses `answer`). Migration: `response` fields → `gives: {kind: value, fields}` of the node; `successOutput.fields` → `end.fields` with the members as object value of the ending node; `answer` → drop, there is one end.
2. **`RunProcess.php`, `{Name}Definition.php` and `Response/{Node}Response.php` are no longer generated.** Before: three more classes per process (door, run step, definition) and one typed response per node. After: `{Name}Handler` holds the run and the graph, objects of `gives: value` are `Command/Handler/{Name}{Value}.php`. Migration: nothing to do; the next build removes the old files when they still carry the generator's marker and are unchanged (files changed by hand stay and yield one warning).
3. **Node bodies that read arrays must be switched.** Before: `$ctx->latest(Node::class)?->data()['key']`, `NodeResult::ok([...])` as the answer, `(new MapResponse())($response)` in call and sub-process nodes. After: the typed getter `$ctx-><node>()?->property`, `NodeResult::ok(<object value>)` (`$this->handle(<Name><Value>::class, field: …)`), `(new MapResponseInto())($response, <Class>::class)`. Migration: replace the array reads by the getter of the node (`{Name}Context`), hand the object value to `ok()`, and give call nodes the class of the callee's `{Command}Response`.
4. **OpenAPI `x-jardis-response: open` is gone.** Before: a process with an undeclared end carried `open`. After: `reference` (end identifier) or `fields` (end fields, typed 200 member). Migration: declare `end` on the process; clients that matched on `open` read `fields` / `reference`.

## [1.42.4] - 2026-10-26

### Fixed
- Delivery-Türen-Aufzählung ohne Command-Türen: `generated-code-recipes` (publish from delivery code, HTTP-webhook/projection, cross-BC status row), `generated-code-wire-transport` (chain intro, "where transport code stands", why a bare command is not callable) and `generated-code-extend` (call chains row, facade chain, "BC facade caches nothing") named only `{agg}()` / `process()` as the doors of a BC. Now also the direct command method `{BC}::{command}()` of a command door at stance `domain` or wider (HTTP route from `outside`).

## [1.42.3] - 2026-10-26

### Fixed
- Skill texts named `process()` as the only cross-BC write path: `generated-code-extend` (V6), `generated-code-recipes` (troubleshooting row), `design-headless-mcp` (door stances) and `design-model-capabilities` (outer door). Now: a cross-BC write goes through the foreign `process()` or a command door at stance `domain` or wider (`{BC}::{command}()`); reads through `{Agg}Read`.

## [1.42.2] - 2026-10-26

### Fixed
- `generated-code-recipes` description still said cross-BC writes go "through `process()`"; now "through its doors" (process or command door at stance `domain` or wider).

## [1.42.1] - 2026-10-26

### Fixed
- Skill texts named retired rules as effective: `generated-code-extend` (G7 service row, V9, table row "Write to another BC"), `generated-code-recipes` (description, Recipe 9) and `design-model-capabilities` (cross-BC call row) described the removed rule `V-XBC-WRITE-TARGET` (cross-BC writes only through the foreign `process()`). Now: a cross-BC write targets a door of the foreign BC at stance `domain` or wider, its `process()` or a command door; `V-CONSUMED-EXISTS` checks the owner's stance.

## [1.42.0] - 2026-10-26

### Changed
- Skills on the door list (Türenliste) of the Builder: who may reach a door is ONE switch per door, its stance `closed · domain · outside · open` as a row in the per-bounded-context file `Doors.json`. `design-headless-mcp` (tool `save_doors`, resources `jardis://doors/{domain}/{subdomain}/{bc}` and `jardis://doors/{domain}`, refusal of the retired keys with `V-DOOR-0` and a hint naming `save_doors`), `design-model-capabilities` (new section 2.4a, stance rows for queries, commands and processes), `generated-code-extend`, `generated-code-recipes`, `generated-code-wire-transport` (rights per door, Create door, `open` process), `start-orientation` (the Access blueprint ships its own `Doors.json`; routing row for the stances).

### Breaking changes (Builder behaviour the skills now describe)
The way forward for every item is a rebuild of the model: there is no migration tool for external workspaces (the migration tool was deleted).

1. **Read door by unique key.** Before: `{Agg}Read` has `get{Agg}ById`/`get{Agg}ByIds` on every aggregate. After: an aggregate with a public unique key has only `get{Agg}By{Key}`/`get{Agg}By{Key}s` (plus the list); `ById`/`ByIds` stay internal over the kernel seam; without a key `id` remains. Way forward: rebuild; switch callers of `getXById` to `getXBy{Key}`.
2. **Right names per door.** Before: one right per aggregate, `{bc}.{agg}:read`. After: one right per door, `{bc}.{agg}:{row}` (e.g. `sales.order:orderList`, `catalog.product:productByIdentifier`, Create `sales.order:createOrder`); `{bc}.process:{name}` for a process. Way forward: rebuild; point `RightsOfRole`/the policy at the new names (or `{bc}.{agg}:*`), otherwise the route answers 403.
3. **Format: stance switches retired.** Before: `visibility` (aggregate, query, process), `expose` (`Closures.json` binding), `subprocessOnly`, `openRoutes` (`project.json`). After: the stance of a door is only its row in `Doors.json`; a retired key is blocker `V-DOOR-0` (the MCP and HTTP write doors refuse it with a hint naming `save_doors`). Way forward: rebuild; write the stances as rows (`save_doors`).
4. **Create guard renamed.** Before: `{BC}/Closure/Guard/Guard{Agg}.php`. After: `GuardCreate{Agg}.php` (one name in every form: `create{Agg}()`, handler `Create{Agg}`, guard). The old `Guard{Agg}.php` stays orphaned and unreferenced after the rebuild: delete it by hand. The guard is generator-owned (the chain comes from `Closures.json`); business logic written into it belongs in the bound closure/rule under `{BC}/Closure/`. Way forward: rebuild; delete the orphan.
5. **Facade, route, OpenAPI, MCP, UI.**
   - 5a. The Create command is a door: row `Create{Agg}`, facade method `create{Agg}()` from `domain`, route `POST /{bc}/{aggs}` (201) and right from `outside`. Before it was never exposable.
   - 5b. An aggregate without an outer door is the state "no read way at `domain` or wider": no `{agg}()`/`{Agg}Read`; `V-AGG-VIS-*` are gone, successors `V-CONSUMED-EXISTS` (now a blocker for a foreign door that is missing or `closed`) and `V-DOOR-2`.
   - 5c. A route and an OpenAPI path stand only at the stance `outside` or wider; `domain` is facade only (no path, no right); `open` stands on process rows only.
   - 5d. MCP: the retired keys of `save_aggregate`, `rename_aggregate`, `save_queries`, `save_closures`, `save_process`, `update_process_metadata` and `update_project_settings` are refused with `V-DOOR-0`; new tool `save_doors`, new resource template `jardis://doors/{domain}/{subdomain}/{bc}`.
   - 5e. HTTP/UI: the switch "In API sichtbar", the `openRoutes` project setting and the visibility columns are replaced by the door table in the API row of the BC page; `PUT /api/doors-file/{domain}/{subdomain}/{bc}` and `POST …/gesture`.
   - 5f. Generated PHPDoc speaks of stances instead of `visibility public`.

## [1.41.0] - 2026-10-25

### Changed
- `start-orientation`: "Importing Access" describes the one variant the blueprint catalog ships, `tenant`; the `single` variant is gone from the text.
- `design-headless-mcp`, `design-model-capabilities`: a process input field takes no request attribute (the former `session` marker and rule `V-INPUT-REQATTR` are gone); the `writeOnly` exclusion names the `tenant`/`user`-marked column instead of the request-attribute column.

## [1.40.0] - 2026-10-25

### Changed
- Marker columns `tenant` / `user` may be varchar, char, uuid or integer (`design-model-capabilities`, `design-headless-mcp`).
- A child entity that takes over the effective tenant column of an ancestor via `adopt` is tenant-filtered by derivation: every query rooted at it gets the automatic tenant filter, the value comes from `adopt`, a further marker on that `adopt` column is refused (`design-model-capabilities`, `design-headless-mcp`, `generated-code-extend`).

## [1.39.0] - 2026-10-25

### Changed
- Skills on the access model of `jardiscore/app` 3.2, `jardissupport/response` 3.0 and `jardissupport/contracts` 2.17: tenant and user are the entity markers `tenant` / `user` (`design-model-capabilities`, `design-headless-mcp`, `generated-code-extend`); a process node reads `$ctx->input()->tenant` / `->user`, there is no actor object (`generated-code-workflow-api`, `generated-code-recipes`, `generated-code-extend`).
- `generated-code-wire-transport`: the right per route (`RequireRight`, `access.rightMissing`), `rights.json`, the `routes.php` signature with `?Closure $revokeSession`, `RevokeSessionOnSuccess`, `Api/{Domain}/system.php` over `SignedInRun` and the template `bin/console system`; the 401/403 table.
- `design-headless-mcp`: project settings `openRoutes` and `sessionProcesses`, Resources `jardis://domain/{domain}/rights` and `jardis://doors/{domain}`.
- `start-orientation`: the Access blueprint with open routes and session processes.
- `generated-code-extend`: the generated location table (`make ablage-tabelle`).

### Removed
- `identifier.scope`, the process-input attribute `tenant`/`subject`, `door` on a process or query, the actor and its domain-root classes from the skill texts.

## [1.38.1] - 2026-10-23

### Fixed
- `design-headless-mcp`, `design-model-capabilities`: the process input field `requestAttribute` takes only `session` (rule `V-INPUT-REQATTR`); tenant and acting subject are carried by the domain actor (`$this->actor()`), a Rule node on a tenant-scoped root takes its scope from `actor()->tenant`. The former `tenant|subject` marker on a process input field and the rule `V-PROC-SCOPE-SOURCE` (no longer existing) are gone from the text.
- `generated-code-wire-transport`: the generated routes read the request attributes for scope columns and for the `session` process input.

## [1.38.0] - 2026-10-23

### Changed
- Skills on `workflow` 5.0 and `response` 2.0, the actor out of the engine: `generated-code-workflow-api`, `generated-code-extend`, `generated-code-recipes` and `generated-code-wire-transport` no longer name the door step `CheckActor`, the actor argument of `ProcessRunner::run`, `ProcessDefinition::actor()` or a per-process `{Name}Actor` class; the actor of a run is the `{Domain}Actor` of the domain context, a node reads it as `$this->actor()` and a sub-process node no longer passes `actor: null` to `context()`. The 401 of an app with a login comes from `RequireSession` of `core/app`, the 403 from `{Domain}CheckAccess` at the top of the door.
- `generated-code-extend`: the location table lists the domain-root artefacts of the actor (`{Domain}Actor`, `{Domain}ActorKind`, `{Domain}Rights`, `{Domain}CheckAccess`, `{Domain}AccessDenied`).
- `design-headless-mcp`, `generated-code-wire-transport`: rule V-DOOR-1 (process half) and the description of the door.
- `start-orientation`: the read doors of the Access blueprint are queries.
- `packages-find-existing`: `jardissupport/response` no longer lists an actor check among its door steps.

## [1.34.0] - 2026-10-18

### Changed
- Skills on `workflow` 3.0, stated explicitly instead of passed through: `generated-code-workflow-api`, `generated-code-extend`, `generated-code-recipes`, `generated-code-wire-transport`, `design-headless-mcp`, `design-model-capabilities` and `foundation-testing` describe the flat envelope `data` (the business object with its `@type`, no map keyed by context name) and the generated handler on `ProcessRunner::forKernel`.
- An end node without an answer: `data` carries only `@type` (`{}` on the wire), stated in `generated-code-recipes`, `generated-code-wire-transport`, `generated-code-workflow-api` and `foundation-testing`.

## [1.33.0] - 2026-10-18

### Changed
- `generated-code-workflow-api`: rewritten for `workflow` 2.3 and the generator of that release - node classes `extends {Domain}Context` with no constructor and `__invoke({Name}Context): NodeResult`, the factory `$this->handle($class)`, reads through `read(handler, filter): ReadResult`, the actor (`{Name}Actor`, `$ctx->actor()` / `$this->actor()`), the generated handler with `ProcessRunner::forKernel` and `BuildResponseData`, the sub-process node through `MapOutcome`, hermetic rule nodes, event nodes ending `route(OnTrue)->withEvents(...)` (not `ok([])`), the envelope data per answer, message keys (`rejects`, `declaredMessageKey`, field `messageKey` of the start validation) and the 5xx cause logged by the package (`LogCause`), never by a node.

## [1.32.0] - 2026-10-17

### Added
- `design-headless-mcp`, `generated-code-recipes`: process input as a scalar list, object or object list - a field carries `list: true` (typed list, no minimum length, `[]` is valid) or `fields: [...]` (object, at most two object levels; `fields` + `list: true` = object list); `save_process` refuses a third level, an empty object, `default` on a list/object, `accepts` inside an object and keys that contradict the kind (`V-INPUT-OBJECT-DEPTH`, `V-INPUT-OBJECT-EMPTY`, `V-INPUT-SHAPE`); a wrong element answers 400 with its index path (`lines[1].quantity`), never 500; recipe with the typed DTO tree and the item class `{Process}{Field}Item`.

## [1.31.1] - 2026-10-17

### Changed
- `start-orientation`: "Importing Access" lists the read doors of the Access blueprint, which are processes (POST): ListMembers and ListOpenInvitations (session doors, owners only, at most 100 entries), ReadInvitation (anonymous, lets the invitee see the invitation before accepting) and, in `tenant`, MyTenants; the variant descriptions name MyTenants (13 processes in `tenant`, 10 in `single`).

## [1.31.0] - 2026-10-16

### Added
- `design-headless-mcp`: blueprint import - the static resource `jardis://blueprints`, the tool `import_blueprint {domain, subdomain, bc, blueprint, variant}` (result, atomicity, name rewriting, bodies into `outputDir`) and its refusals 404, 412 `DOMAIN_NOT_CONFIGURED`, 409 `CONFLICT` (BC or output folder exists - here not "already done") and 409 with `details.collisions`; the imported BC is a normal BC.
- `start-orientation`: "Importing Access" - choosing the `tenant` or `single` variant, `AUTH_TOKEN_KEY`, the first admin through Register (`ACCESS_REGISTRATION`), Invite handing over a token instead of sending mail, the token model and the request attributes `jardisSubject`, `jardisTenant`, `jardisRole`; routing row to `design-headless-mcp`, `support-auth`, `core-kernel`.

## [1.30.0] - 2026-10-16

### Added
- `design-model-capabilities`, `design-headless-mcp`, `generated-code-extend`: the aggregate root key `visibility: internal|public` (an internal aggregate has no outer form - no `{agg}()`/`{Agg}Read`, no exposed command, route or OpenAPI path; usable family-internally; rules `V-AGG-VIS-1` to `V-AGG-VIS-5`; MCP `save_aggregate` `graph.visibility`, `rename_aggregate` `visibility`).
- `design-headless-mcp`, `design-model-capabilities`, `generated-code-extend`, `generated-code-recipes`: BC-declared ENV keys (`BC.json` `env[]` via MCP `save_bc_env`, values in the one project `.env` through `save_runtime_env` block `domain`, body reads `$this->resource()->env('<KEY>')`; rules `V-RT-10` to `V-RT-13`).
- `generated-code-recipes`: how a Rule node binds its inputs (`ruleArgs[{param, source}]`, source `latest` of an earlier station), plus troubleshooting rows for internal aggregates, `V-QDEF-26`, the attribute 403 and refused ENV values.

### Changed
- `generated-code-workflow-api`, `design-headless-mcp`, `design-model-capabilities`: a Rule node is no longer limited to a Closure with exactly one command/aggregate input - the short form `ruleSubject.payloadField` stays, the long form `ruleArgs` binds every input (`V-PROC-RULE-ARGS`, `V-PROC-RULE-ARGS-XOR`).
- `design-model-capabilities`, `design-headless-mcp`, `generated-code-extend`: `writeOnly` is readable family-internally through a declared query with visibility `internal`; no outer form carries it. `design-headless-mcp`: query rule range now `V-QDEF-1..26` (`V-QDEF-26`: a query name must not equal a derived read way).
- `generated-code-wire-transport`, `generated-code-extend`, `design-model-capabilities`, `design-headless-mcp`: a door whose required request attribute is missing answers 403 `request.attributeMissing` through the per-route middleware `RequireRequestAttribute` (`jardiscore/app` >= 1.8) instead of a 500.

## [1.29.0] - 2026-10-15

### Changed
- `packages-find-existing`: catalog lines for `jardissupport/auth` (session and token services as one bundle, role claim in the session), `jardiscore/kernel` (the bootstrap packer assembles the session and token services from configuration), `jardissupport/contracts` (authentication, token and session-service ports) and `jardissupport/data` (field mapping can skip null values for write-only columns); catalog regenerated.

## [1.28.0] - 2026-10-14

### Changed
- `generated-code-wire-transport`: the middleware pipeline now names `jardiscore/app` >= 1.6 and the concrete wiring in the generated `middleware.php` (`RequireSession` over `SignedTokenAuthenticator`, no middleware factory); new bullet on the token model (signed access token, key `AUTH_TOKEN_KEY`, no database access per request, refresh through `DbTokenStore`); the `door: anonymous` example is a public read, no longer login or accept-invite (identity doors come from the package side).
- `design-headless-mcp`: the `middleware` setting names `jardiscore/app` >= 1.6 and the env key `AUTH_TOKEN_KEY` the default session guard needs.
- `packages-find-existing`: the `jardissupport/auth` line names signed sessions (catalog regenerated).
- `start-orientation`: the front-door lookup row names signed access tokens (`AUTH_TOKEN_KEY`, `support-auth`).

### Removed
- `packages-find-existing`: the `jardissupport/identity` catalog line (identity is superseded; the Builder "Access" blueprint follows). A skill `support-identity` is not part of this bundle.

## [1.27.0] - 2026-10-14

### Added
- `generated-code-wire-transport`: the call chain through the app-wide middleware pipeline (`public/index.php` loads `bootstrap.php` -> `middleware` entry -> `Routes::middleware()` -> generated `routes.php`), the anonymous door (`door: anonymous` -> `$routes->anonymous()->{verb}`), session attributes in the handler (`RequestAttribute::SUBJECT`/`TENANT`/`SUBJECT_ID`/`SESSION`) and the 401/500 error path.
- `design-headless-mcp`: the project setting `middleware` (`update_project_settings`, default `["session"]`, `[]` switches the session off), its read side (`jardis://root` `middleware`, `jardis://project` `middlewareEffective`), `door` on `save_process`/`save_queries` (full replace), rule V-DOOR-1 and `jardis://doors/{domain}`.

## [1.26.0] - 2026-10-14

### Added
- `packages-find-existing`: catalog line for `jardissupport/identity` v1.0.0 - framework-free identity management (users, tenants, memberships with roles, groups, invitations, password reset, tenant switch) on top of auth, repository, dbquery and validation (catalog regenerated).

## [1.25.1] - 2026-10-14

### Changed
- `successOutput`: the query form is withdrawn, only fields remains (`design-headless-mcp`, `design-model-capabilities`, `generated-code-recipes`, `generated-code-extend`).

## [1.25.0] - 2026-10-14

### Added
- `start-orientation`: a lookup row routes "cross-cutting concern at the HTTP front door (session, CORS, request id, rate limit)" to `core-app`, section Middleware.
- `generated-code-extend` (decision tree): a branch for what applies to every door equally and needs no domain model - not a process node, not a closure, but PSR-15 middleware (`Routes::middleware()`, `core-app`); a missing general middleware is a gap to report in `jardisCore/app`.
- `packages-find-existing`: the catalog line of `jardiscore/app` names the global and per-route PSR-15 pipeline and the ready-made `RequireSession` (catalog regenerated).

## [1.24.0] - 2026-10-14

### Added
- `start-orientation`: a "Platform boundary" block opens phase 1. The Jardis packages are the build platform and are used first; packages and the generator are immutable for an app developer (no patching of `vendor/`, no edits in generated trees); a gap in a package or the generator is reported as an issue in the affected Jardis repository (generator: `jardisTools/builder`, skills: `jardisTools/dev-skills`) instead of being rebuilt, and interim dev code lives in the process scope (Closure, Service, Query) until the gap is delivered. The two capability catalogs are named: `packages-find-existing` and `design-model-capabilities`.
- `packages-find-existing`: a note after the catalog (generated from `RenderCatalogTable`) — packages are consumed from Packagist only; a missing capability is an issue in the package repository, not project code that imitates the package.
- The managed `AGENTS.md` block (router, profile `jardis`) carries the same platform boundary in a short paragraph.

### Changed
- `design-model-capabilities`: the reference to files of the Builder repository (`.claude/spec/*`), which an app developer does not have, is replaced by the statement that the generator itself (validation, `jardis mcp` resources) is the source of truth.

## [1.23.0] - 2026-10-14

### Added
- `generated-code-recipes` (Recipe 6), `design-headless-mcp`, `design-model-capabilities`: the optional process key `successOutput` is documented. A process can declare its 200 `data` instead of deriving it from the end node, in exactly one of two forms: `fields` (`@type` plus exactly the declared fields from the end node's `data`, trimmed; nullable without a value answers `null`; a missing or mistyped required field is a 500 with rollback) or `query` (the list envelope `{@type, items, total, limit, offset}` of a public query of the own BC, run by the end node through the kernel seam). The OpenAPI types the same answer; an end node without payload (event, Rule) with a required field or the query form is the blocker `V-PROC-SUCCESSOUT`. Set through `save_process`; without the key the answer stays derived.

### Changed
- `generated-code-workflow-api`: the Process answer takes its `data` from the end node's return (`getChain()`), the `WorkflowContext` slot `response` / `setResponse()` is not read by the generated code. `generated-code-extend`: the two statements "a Process answers with the reference value" name the declared answer as the exception.

## [1.22.3] - 2026-10-14

### Changed
- `design-model-capabilities`, `design-headless-mcp`, `generated-code-extend`, `generated-code-wire-transport`: the format markers of the Builder are documented. `identifier.scope` makes a public key unique per tenant (one unique index over scope + key; the row "composite unique key is not available" is corrected), `requestAttribute` takes a root column (and a process input field) from the request attribute `tenant` / `subject` instead of the client (only `tenant` filters reads, a missing attribute fails the route closed), `writeOnly` keeps a column in the write contract and out of every output, and `computed` is listed with its limits. The attribute names are `RequestAttribute::SUBJECT` / `::TENANT` of `jardissupport/contracts` >= 2.8.0.

## [1.22.2] - 2026-10-13

### Changed
- `design-headless-mcp`, `design-model-capabilities`, `foundation-testing`, `generated-code-extend`, `generated-code-recipes`, `generated-code-versioning`, `generated-code-wire-transport`: the `messageKey` a rule declares in the closure catalog is binding. The guard and the process rule node put it into the 422 response; the key from `RuleResult::reject()` is not taken over then. Command and process doors name the 422 keys as a closed enum. The 422 stays open as soon as a reachable rule has no catalog key, a developer body of the own BC is reachable, or a cross-BC / external-call node is reachable next to the rules.

## [1.22.1] - 2026-10-13

### Changed
- `generated-code-workflow-api`: the node source of an event field (`latest` / `all`) must be an aggregate Command of the own BC with an identity chain. A Query call, a Process call, a foreign BC, a sub-process or event node as source and a referenced aggregate that cannot be loaded are rejected by the blocker `V-EVT-NODE-ELIGIBLE` at validation and at every build door; an event node without an event field is rejected by `V-EVT-MIN-ONE`. The generated code carries no throwing placeholder for an unresolved binding.
- `generated-code-extend`: on rebuild, developer-changed and developer-own methods of a node class always stay; an untouched generated helper method other than `__invoke` / `logic()` stays only while a kept method uses it (call, also nullsafe or static, or its name inside a string; case-insensitive), and an unused helper appended by an earlier build disappears with the next build. A directory directly under `{BC}/Process/` that is no process of the model and holds no generated node file is kept and reported as a build warning with its path; an orphaned generated process directory is removed with its content.
- `design-headless-mcp`: `save_aggregate` reports `valid` / `errors` / `warnings` and still writes when blockers exist, so the caller has to check `valid`; `graph.adopts` omitted or `null` keeps the stored adopts, `[]` clears them, a sent list replaces them for all nodes. `write_definitions` and `set_aggregate_tables` report the blockers of the written aggregate the same way, or `notValidated` with the reason.
- `generated-code-recipes`: two troubleshooting rows, one for a build blocked by an event field source and one for a kept and warned directory under `{BC}/Process/`.

## [1.22.0] - 2026-10-13

### Added
- `generated-code-recipes` Recipe 11 Case B and Recipe 12: a transient database conflict (MariaDB 1020 with `innodb_snapshot_isolation=1`, deadlock 1213/40P01, serialization 40001; typed `TransientConflictException`, contracts 2.6.0, repository 1.6.0) answers 409 `stale_write` / `stale_delete` with `violated: []`, not 500. On MariaDB/MySQL the whole process transaction is rolled back, the conflict reaches the process bracket (not the node) as the typed exception and the bracket answers 409; a node retry does not take place. The way to repeat is a client retry in a new transaction. Warning: dev code catching `\Throwable` and carrying on swallows the type and writes on in autocommit.
- `generated-code-extend` and `generated-code-wire-transport`: the 409 rows name the transient database conflict.

## [1.21.0] - 2026-10-13

### Added
- `generated-code-recipes` Recipe 12: the 409 `duplicate` payload carries `violated` (outer field names of the hit unique columns, child fields as `<kindProperty>.<field>`, `[]` for unknown columns and every `stale_write` / `stale_delete`; columns from `UniqueViolationException::getColumns()` / `getTable()`, contracts 2.5.0, repository 1.5.0).
- `generated-code-recipes` Recipe 11 Case B: the gatekeeper node hands its read value as `expected: ['<outerField>' => $current]` through the write facade; measured picture of 20 concurrent workers on MySQL, MariaDB and Postgres (0 duplicates, 20/20 only with client retry on 409); the give-up node of a retry guard must pass the gatekeeper's 409 on.
- `generated-code-extend`: write facade `expected` (family-internal, root writers only) and the 409 `violated` form.
- `generated-code-versioning`: `v{N}` variants of a root-writer handler adopt `__invoke(array $expected = [])`.

## [1.20.0] - 2026-10-13

### Added
- `generated-code-recipes` Recipe 13 (write a `computed` field through the family-internal `Set{Entity}Computed`) and Recipe 14 (process transaction bracket: default on, 4xx end status rolls back, events only after the commit, `runInTransaction: false` opt-out with `V-PROC-TX-OPTOUT`).
- `generated-code-versioning` section 3 "HTTP front door" (`X-Jardis-Version` header, `jardisVersion` attribute, `meta.version`, baseline fallback, 400 `request.versionUnknown`, `versions` in the domain manifest, `V-VERSION-DRIFT`) and section 4, a recipe for serving a `v2` variant over HTTP.
- `design-headless-mcp` names `computed` on `save_aggregate`, the process input types from the backend (`inputTypes`, `valueList`), the transaction default with its opt-out warning and `versions` via `update_domain_manifest` / the resource `jardis://domain/{domain}/manifest`.

### Changed
- `generated-code-extend`: the Rule `aggregate` input carries the aggregate entity with child getters (`given.root`, `ClosureTestCase::aggregate()`); a node whose `consumedCalls` resolve into a foreign BC is a Cross-BC-Call node without `crossBcCall` (Service `{Process}{Node}`); decision-tree row for computed fields.
- `generated-code-recipes`: a Process answers by default with the reference value of its last own Command node; Process input types are the scalar vocabulary of the aggregate door with a strict date gate; the "No path keeps committing" statements in Recipe 11 and `generated-code-workflow-api` are corrected (a 4xx end status rolls the run back).
- `generated-code-wire-transport` passes the class version through the transport (`X-Jardis-Version` to `$version`, `meta.version`).

## [1.19.0] - 2026-10-09

### Changed
- `generated-code-wire-transport` separates the status codes: a unique-key duplicate is always 409 `duplicate` and never 422; 422 belongs to the Rules-Layer only. The root `PUT` writes root fields only, children are maintained through `Update{Child}` / `Add{Child}` / `Remove{Child}`, and the root PUT route exists only for a Command marked `expose: true` in `Closures.json`.
- `design-model-capabilities` names the child commands for `Update{Root}` and asks for an explicit `identifier {stage: column, column: identifier}` on every child with an identifier column (otherwise finding ID-2).
- `design-draft-schema` gives every `erm: many` child table its own `identifier` column with a single-column unique index, declared on the Aggregate as `identifier {stage: column}`.

## [1.18.0] - 2026-10-09

### Added
- `design-model-capabilities` documents the generated `Update{Singular}` command for every `erm: many` child (full replacement, child identifier only in the path, `PUT …/{children}/{childId}` once exposed) next to `Add{Singular}` and `Remove{Singular}`.
- `design-headless-mcp` states that child commands (Add/Update/Remove per `erm: many` child) are listed in the `catalog` Resource with `httpMethod`/`target` and exposed via `bindings.<Command>.expose` — full MCP parity.

## [1.17.0] - 2026-10-08

### Changed
- The closure skills (`generated-code-extend`, `generated-code-recipes`, `design-headless-mcp`, `design-model-capabilities`) describe the Closure test as a task for the AI: written from `examples[]` against the generated `ClosureTestCase`, with the work package pointing to `files.test`, `testExists` and `runTest`.
- `generated-code-extend` and `foundation-testing` name the single hermetic `tests/Unit/Closure/{Domain}/ClosureTestCase.php` (helpers `make()`/`readsReturn()`/`usesReturn()`); no skill mentions a generated test any more.

## [1.16.0] - 2026-10-08

### Changed
- The aggregated `AGENTS.md` lists each Jardis vendor package as a short block instead of its full `AGENTS.md`: the capability from `catalog/manifest.json` (else the package intro), `Use when`, the skills to load and the docs URL. A typical project file shrinks from about 47 KB to below 16 KB.
- The Codex size warning (`AGENTS.md is N bytes, above the Codex limit ...`) appears only when `codex` is listed in `hosts`.

## [1.15.0] - 2026-10-08

### Added
- Skill `design-model-capabilities` (profile `jardis`, zone `pre`): the law "use the platform before you program", per Jardis tool (schema, aggregate, value list, query, process, closure, field map, strategic layer, tooling) the settings, allowed values, generated effect and MCP/UI door, the list of what Jardis does not have, the mandatory capability table "model element → Jardis capability → used / not used" with an example, and the reading order before the first interview.

### Changed
- `foundation-working-principles`: new rule 4 "Use the platform before you program", `next` adds `design-model-capabilities`.
- `start-orientation`: the design phase and the routing table point to `design-model-capabilities` before the interview.
- `process-concept` and `process-write-prd`: in a Jardis project the capability table is a mandatory part of the concept and the PRD.
- The bundle has 34 skills; the profile `jardis` installs 34, `core` stays at 25 (README, `AGENTS.md`, overview pages, `BundleSkills`).

## [1.14.1] - 2026-10-08

### Changed
- The "exists and is not a reviewer shell of the plugin; the file was left unchanged." notice is collected into ONE summary line per install (names shortened after five).

### Documentation
- README: `AGENTS.md` and `.agents/skills/<package>/` change on every install/require of a Jardis package and belong in the commit.
- `generated-code-wire-transport`: the root update carries no child lists.

## [1.13.0] - 2026-10-08

### Added
- **Key `extra."jardis/dev-skills"."hosts"`**: the tools that get reviewer shells, a list of `"claude"`, `"codex"`, `"cursor"`, `"copilot"`, `"gemini"`. Without the key it is `["claude"]`; an invalid value (not a list, unknown name) warns and counts as absent.

### Changed
- Reviewer shells are written only for the listed hosts (before: always all five). A host that drops out of the list loses the shells the manifest lists for it on the next install; foreign files stay, emptied `…/agents` folders go.
- `.gemini/settings.json` is created or changed only with `gemini` in `hosts`; without it an entry of an earlier run is taken out. `.agents/skills`, `.claude/skills`, `AGENTS.md` and the `CLAUDE.md` import do not depend on `hosts`.
- Projects that rely on shells for Codex, Cursor, Copilot or Gemini add the matching names to `hosts`.

## [1.9.0] - 2026-10-04

### Changed
- `process-close`: new order archive before delivery: docs sync and digest (4) → archive the folder (5) → delivery (6) → retro (7); the delivery carries no working papers.
- `process-close`: the workshop folder is archived instead of deleted: `docs/vorhaben/<name>/` is moved to `tmp/archiv/<name>/` (`tmp/archiv/` sits in the managed block of `.git/info/exclude` in both modes, `.gitignore` is never touched); in committed mode only the removal is committed, with `process-docs: local` it is moved without a commit.
- Squash merge is the rule: `git-push-and-open-pr` states the merge method, `git-setup-repository` sets `allow_merge_commit` and `allow_rebase_merge` to `false`.

## [1.8.2] - 2026-10-04

### Changed
- `process-concept`: the progress head line `Type` is `feature` or `bug` only (the former `project` is gone; a head without a valid type shows "type missing"), and `BC` names exactly one bounded context — a workshop never spans more than one BC (Jardis builder, decision 2026-10-04).

## [1.8.1] - 2026-10-04

### Added
- `generated-code-extend` section 11 "The way": model, check, build, hand code, tests, QA, one skill per step; linked from `process-run-stage` and `start-orientation` (DS4).
- Brief template: input line "Skills of the phase", gates line "Model check". Project profile template: lines "Door tests", "Model check", "Model per tier", "Backlog file" (DS4).
- FINDINGS format: third value `- **Finding <n>:** decided — <one sentence: what the human decided>` (DS4).
- Progress head: free line `- **Verdict:** green|red E<n> <date>`, written by step 8 of `process-run-stage`, deleted at the merge (DS4).
- `process-run-stage`: stop wish read before each new phase (tool-neutral); model checks run before the gates; a gate that cannot run leaves the stage unchecked (DS4).
- PROGRESS.md template: three closing sections with exact line grammars — `## Acceptance check` (`- <n>: met|gap|deferred — <evidence>`), `## Open points` (`- <text> — resolved|backlog|rejected — <due sentence>`), `## Knowledge` (`- yes|no — <entry>`); a missing line or missing evidence means "not checked" (DS5).
- `design-headless-mcp`: `run_qa`, `run_make_target`, `stop_make_target`, `post_workshop_card`, the workshop resources (`jardis://workshops[/{name}]`, `jardis://closed-workshops`, `jardis://project/make-targets`) and the section "Workshop build control" (DS6).

### Changed
- `process-run-stage`: one branch per undertaking, created only when missing; the merge per stage keeps the branch (DS4).
- `process-close`: the backlog location comes from the profile line "Backlog file"; order triage → lessons → acceptance → docs sync and digest → delivery → delete the folder after the delivery (DS4, DS5).
- `process-verify`/acceptance gate: the gate returns CRITERION/VERDICT, the main session writes them as `## Acceptance check`; phase `close` is written only when the human accepts (DS5).
- `process-resume`: a folder is active until the closing deletes it (DS5).
- Open-question gate: escalation names the next stronger tier, not a model (the tool shells write no model).

## [1.8.0] - 2026-10-03

### Added
- **Key `extra."jardis/dev-skills"."agents-md"`** (`"aggregate"` or `"none"`; any other value warns and counts as absent). `none` keeps the plugin's managed block out of the `AGENTS.md` of the project, and also the import block in `CLAUDE.md` and the entry in `.gemini/settings.json`.
- **Default by root package name.** Without the key, a project whose root package has a vendor part beginning with `jardis` (`jardis/`, `jardiscore/`, `jardissupport/`, `jardisadapter/`, `jardistools/`) gets `none`; every other project gets `aggregate`, as before. An explicit value beats the default.

### Changed
- Jardis packages get no managed block in their `AGENTS.md` any more, which is a deliverable and no workplace. A block, import block or Gemini entry an earlier release wrote there is removed at the next install (text outside the block stays byte for byte; an `AGENTS.md` the plugin created and that is empty afterwards is deleted). Skills, reviewer agent files, manifest and exclude block are unchanged; projects with another root package name see no difference.

## [1.7.1] - 2026-10-03

### Fixed
- **Changelog.** Entries for 1.6.0 and 1.6.1 added.
- **Overview pages (en, de).** The subtitle names the current version instead of 1.5.0; the reviewer-role count, the skill count in the installation picture and the `bundled-skills` comment name the profile (17 or 19 roles, 25 or 33 skills); the areas `design` and `generated-code` are marked as profile `jardis`.

## [1.7.0] - 2026-10-03

### Added
- **Installation profile `core | jardis`.** Every bundled skill declares `profile: core` or `profile: jardis` in its frontmatter (new required field, checked by the validator). `jardis` holds the eight skills for the Jardis Designer and its generated code (`start-orientation`, `design-*`, `generated-code-*`); the other 25 are `core`.
- **Profile resolution** in every run: the key `extra."jardis/dev-skills"."profile"` (`"core"` or `"jardis"`; any other value warns), else an installation from before 1.7.0 keeps `jardis`, else detection of a package folder `vendor/jardis*/*` other than `jardis/dev-skills`. The manifest records the profile of the last run (optional field, schema stays 1). A Jardis package that arrives later pulls the Jardis skills in, one that goes takes them out again (changed folders are backed up).
- **Router blocks per profile.** `router/AGENTS-router.md` carries a `profile:jardis` and a `profile:core` area; the core router has a `## PHP projects` section instead of `## Jardis projects`. Both stay within 4 KiB.
- **Reviewer shells per profile.** In the profile `core` the roles `plan-review-packages` and `plan-review-ddd-tactics` get no agent files (17 instead of 19 roles); existing files stay.
- **`packages-find-existing` as the bridge into Jardis.** The catalog is for any PHP project and states which packages install on their own: every `jardissupport/*` and `jardisadapter/*` package, none of which requires `jardiscore/*`.

### Changed
- A fresh project without a Jardis package installs 25 skills instead of 33. Existing installations are unchanged: they keep all 33 skills and stay unmarked in the manifest until the key `profile` is set.

## [1.6.1] - 2026-10-03

### Changed
- **`design-headless-mcp` and `design-draft-schema` match the MCP parity of the Builder.** `import_schema` normalises `tables` like `analyze_schema` and the UI and writes the analysis report; `save_process` keeps the stored layout when `layoutJson` is omitted; Closure catalog entries, `rename_closure`, `rename_value_list` and `set_stack_selection` state their clearing and `confirm` rules; the output directory is set with `update_project_settings` (`outputDir`).

## [1.6.0] - 2026-10-03

### Added
- **`git-rules: "delegated"`.** A third value of the `git-rules` key: the session creates the branch and the commits itself, merge and push stay gates of the human. The router carries a second area (`<!-- git-rules:delegated -->`); the installer keeps exactly one of the two git areas, or none with `false`. Any other value stays strict and warns.
- **`process-review-board`: `FINDINGS.md`.** The merged list with its rulings is written to `docs/vorhaben/<name>/FINDINGS.md`, with the new template `templates/FINDINGS.md`.
- **`(Addendum)` mark.** A line changed after the approval ends with `(Addendum)` in `process-write-prd`, `process-write-plan` and `process-concept`.
- **`process-write-prd`: solution in model building blocks.** The part `## Solution` is described in Aggregate, Process, Query, Rule, Value list and the like; what the model does not carry is named as hand code. The skeptic reviewer checks it.
- **`generated-code-extend` section 10: boundary between model and hand code.** One table of what the generator owns and what is written by hand.
- **`process-concept` and the progress template: five optional head lines.** `Title`, `Type`, `Ticket`, `BC` and `Skipped` may follow the four required lines.

### Changed
- **Project profile read earlier.** `process-concept` reads `.claude/PROJECT_PROFILE.md` before the first interview question, `process-write-prd` at entry.
- **`process-write-plan`: tests as a step.** The order inside a stage is generated, by hand, then tests.
- **`foundation-testing` section 6 describes the generated test scaffold** `tests/Support/{Domain}/` and `new DomainKernel(projectRoot:, connection:)`; `generated-code-extend` lists it among the ForceOverwrite files.
- `process-run-stage`, `process-close`, `process-resume` and `docs/SKILL-FORMAT.md` name both git stances.

## [1.5.0] - 2026-10-02

### Added
- **`process-concept`: the understanding sheet.** `docs/vorhaben/<name>/UNDERSTANDING.md` with six fixed sections (two more for a bug) is the third concept form, with the template `templates/UNDERSTANDING.md`.
- **`process-write-prd`: solution and decisions.** A `## Solution` part (BC, New, Changed) and numbered `### Decision <n>` blocks with the line mark `(Decision <n>)`.
- **`process-write-plan`: four lines per stage.** After `Depends on` follow Generated, By hand, Done when and Halt; Generated and By hand use the entry form ``<Kind> `<Name>` · <note>``, separated by `; `, or `none`.
- The follow-up documents carry the new formats: the overview pages (en, de), `start-orientation`, `process-resume`, `process-run-stage`, `process-verify`, `process-close`, the review board with its reviewer texts and the progress template now name the understanding sheet, the PRD solution and decisions parts and the four stage lines.

### Changed
- `process-concept`: the concept artefact is no longer "never prose"; the sheet is the one allowed text form, and the approval covers the sheet.
- `process-write-prd`: the part "Open decisions" becomes "Decisions"; "Source" points to the approved sheet and the picture.

## [1.4.0] - 2026-10-01

### Added
- **33 bundle skills under a new naming scheme.** Names start with the prefix of their area: `start-`, `packages-`, `design-`, `generated-code-`, `foundation-`, `git-`, `knowledge-`, `process-` and `code-review-`. 18 skills are renamed; 15 are new: ten `process-*` skills (tier choice, concept, PRD, plan, review board, stage run, verification, closing, resume, existing-capability check), `code-review-change`, `foundation-php`, `foundation-working-principles`, `knowledge-maintain-pool` and `knowledge-record-decision`.
- **Redirect skills for the 18 old names.** An update from 1.3.x installs one small skill per old name that points to the new name; old `bundled-skills` globs (for example `platform-*`) keep selecting the renamed skills.
- **Manifest** `.claude/skills/.jardis-managed.json`: the plugin records every skill folder it installs and removes only those on update and uninstall. Skill folders of the user are never touched. A manifest written by a newer plugin version is left alone. Locally changed skill folders are moved to `.claude/.jardis-backup/` before they are replaced; a symlinked skill folder is neither backed up nor removed and ends up as a warning.
- **Second skill target** `.agents/skills`, next to `.claude/skills`.
- **Reviewer shells for five tools.** The 19 reviewer sources of `process-review-board` are written as agent files for Claude Code (`.claude/agents`), Codex (`.codex/agents`), Cursor (`.cursor/agents`), GitHub Copilot (`.github/agents`) and Gemini (`.gemini/agents`). A file the plugin did not write is never overwritten.
- **Router text in the managed `AGENTS.md` block**: the process tiers and the phase-to-skill table. The block warns when `AGENTS.md` grows past 32 KiB, the limit up to which Codex reads the file.
- **`CLAUDE.md` import and Gemini context entry.** A managed block in `CLAUDE.md` imports `@AGENTS.md`; `.gemini/settings.json` lists `AGENTS.md` in `context.fileName`.
- **Knowledge pool tools.** `scripts/pool-check.php` (linked as `vendor/bin/pool-check.php`) checks the page layout, links, path references and size caps of the pool in `.claude/wissen/` and the progress head and plan caps of the work folders in `docs/vorhaben/`; it only reads. The `commit-msg` hook (`scripts/commit-msg`) warns when a `feat:` or `fix:` commit carries no `Wissen:` note or a malformed one. **The hook only warns and never rejects a commit.** `git-setup-repository` installs it through `scripts/install-commit-msg-hook`; `scripts/check-commit-messages` runs the same check over a commit range in CI.
- **Switch `extra."jardis/dev-skills"."git-rules"`.** The git rules of the router are on by default; `false` switches them off.
- **Switch `extra."jardis/dev-skills"."process-docs"`.** `committed` (default) leaves everything to the commit; `local` writes a managed block to the Git exclude file (`.git/info/exclude`) that keeps the process document folders, the files the plugin installs and the manifest out of the commit. The backup folder is excluded in both modes.
- **Validator** (`SKILL-FORMAT` v6): zone `process` (250 lines), persona `O`, area prefixes, a link check for `prerequisites` and `next`, and a check of the rule markers with their cap figures.
- **Release gates:** `make check-public-text` (local home paths and private terms in shipped text; also in CI) and `make check-changelog-top VERSION=x.y.z` (the top version heading of this file is the version to tag).

### Changed
- `AGENTS.md` that is a symlink, or lies behind one, is no longer written. The plugin leaves the file unchanged and warns; to keep the managed block, make `AGENTS.md` a regular file and let `CLAUDE.md` import it with `@AGENTS.md`.
- An update from 1.3.x migrates only in the second Composer run: the update run is still driven by the old plugin code. Run `composer install` once more after the update.
- Without a manifest (first run after an update from 1.3.x), the fixed list of the old and new bundle skill names decides what is installed and removed, no longer a name prefix. Backups of locally changed skill folders moved from `<name>.backup` next to the skill to `.claude/.jardis-backup/`.
- The bodies of the generated-code and headless-MCP skills are English.
- **`bundled-skills` defaults.** Without the key, all 33 bundle skills are installed (1.3.x: only the catalog, start and MCP skills). `false`, an empty list and an invalid value install only the mandatory groups `foundation-*` and `process-*` (an invalid value also warns); a glob list or an `{include, exclude}` object still selects, and the mandatory groups are always added.
- Diff emission follows in a later version; `generated-code-versioning` does not describe it yet.

### Removed
- Nothing is removed in this version. The 18 redirect skills for the old names are removed in 2.0.0; switch to the new names before then.

## [1.3.6] - 2026-09-29

### Changed
- CI: Dependabot configuration unified, unused Claude workflow removed, `composer/composer` dev requirement updated. No user-visible changes to the skills.

## [1.3.5] - 2026-09-29

### Changed
- Public skills no longer refer to private knowledge sources.

## [1.3.4] - 2026-09-27

### Changed
- **Closure-Editor consumer state caught up (2026-09-27).** `jardis-mcp-consumer`: load-door fields `dockable`/`usedAt`/`usedAtUnknown`/`scalarTypes`/`policyCoverage`, the `…/work` package (`body`, `files.stubExists`/`testExists`) and its HTTP twin `GET /api/closures/.../work`, plus a rename/delete cascade over every `uses` reference instead of Set members only. `platform-cookbook` recipe 10 names the authoring path (Closure-Editor or `save_closures`) and the work package before the `__invoke()` body; `platform-implementation` states that a Closure rename does NOT move the dev stub (warning instead of merge) and a delete with references returns `409 IN_USE`; `platform-workflow` names rule-node capability (verdict + exactly one input) as its own blocker condition before `ruleSubject.payloadField`; `jardis-start-here` routes headless Closure authoring to `jardis-mcp-consumer`.

## [1.3.3] - 2026-09-26

### Fixed
- Skills caught up on the Rule-subject state: aggregate input, Specification glossary, Closure lifecycle tools and the Rule node.

## [1.3.2] - 2026-09-26

### Fixed
- Skills caught up on the "Closure with contract" state: n-input contract and the MCP work package.

## [1.3.1] - 2026-09-26

### Fixed
- Skills caught up on the Closure move: `Rules.json`, the `{BC}/Rule/*` paths and the MCP tool names now read `Closures.json`, `{BC}/Closure/*/*` and the `*_closures` tools.

## [1.3.0] - 2026-09-24

### Fixed
- Four skills caught up on the generated tree: the aggregate collector directory is now `Model/`, and the Process path no longer contains `processes/`.

## [1.2.9] - 2026-09-20

### Fixed
- `platform-usage`: reference path updated to the projection-conventions page.

## [1.2.8] - 2026-09-06

### Changed
- **`rules-frontend` sharpened (stack-agnostic, 2026-09-06).** Four sentences drawn from a large refactoring: shared mechanics have a measurable denominator (N users / 0 private copies); every derivation lives in a DOM-free module beside the component; URL/query parameters are an external contract read in one place; behaviour-preserving refactoring starts with characterisation tests and pre-change snapshots. No framework named, no new axis.

## [1.2.7] - 2026-09-06

### Fixed
- Definition files are JSON: documentation caught up in six skills, plus `examples/Schema.json`.

## [1.2.6] - 2026-09-05

### Fixed
- Hand-editing definition files is no longer documented as an entry path.

## [1.2.5] - 2026-09-05

### Changed
- Skill history narratives removed; seven consistency defects fixed.

## [1.2.4] - 2026-09-03

### Changed
- `platform-implementation`, `platform-cookbook`, `jardis-mcp-consumer`: every query is a paginated list now (`limit` mandatory, `form` retired with V-QDEF-24, `Lists.yaml` and the derived selector retired 2026-09-03). Rules read the list over the Kernel-Naht (`limit: 1`, decide on `total`); the AI path (`save_queries` → `save_rules reads:` → `build` → rule body) is documented with the "open invoices" example, plus the new drift category `dev_code_dangling_handler`.

## [1.2.3] - 2026-09-02

### Fixed
- `jardis-mcp-consumer`: removed references to an inventory document; the catalog is the live surface.

## [1.2.2] - 2026-08-27

### Fixed
- `platform-*` skills: key-bulk read `getBy{PluralKey}s` and the list-handle rule synced.

## [1.2.1] - 2026-08-27

### Fixed
- `platform-implementation`: outer-door route convention R3 and a clarification of V12.

## [1.2.0] - 2026-08-23

### Added
- `jardis-mcp-consumer`: MCP parity for `Queries.yaml` and the schema SQL export; `jardis-start-here`: the Query-Designer.

## [1.1.0] - 2026-08-23

### Added
- **Five `do-*` Gitflow skills for project repositories** (bundle grown to 18, opt-in count to 15): `do-git-branch`, `do-git-commit`, `do-git-push` (the daily branch → commit → PR flow), `do-project-git-setup` (one-time Gitflow setup: develop branch, repo settings, branch protection ruleset, hooks — deliberately no version tag, no release, no Packagist), and `do-git-compliance` (10 project checks: hooks, uncommitted secrets, Gitflow branches, CI wiring, branch sync). Adapted for application projects from the internal package-release skills; the required status checks match the app template's `ci.yml` job names (`phpcs`, `phpstan`, `tests`). Opt in via `"bundled-skills": {"include": ["do-git-*", "do-project-git-setup", ...]}`.

## [1.0.7] - 2026-08-23

### Fixed
- Catalog docs: removed two nonexistent packages from the excluded list.

## [1.0.6] - 2026-08-22

### Changed
- Docs: the term "Koffer" renamed to "DomainKernel" in README, manifest and skills.

## [1.0.5] - 2026-08-15

### Changed
- Skill bodies sharpened to their WHAT role (implementation-internal material removed).

## [1.0.4] - 2026-08-13

### Changed
- **`auto-release.yml` deployed (fleet standard, byte-identical to the 14 sibling repos).** Releases of this repository are now driven by the `Auto Release` workflow: `fix/*` / `hotfix/*` merged into `develop` produces an automatic PATCH release; `feature/*` opens a release PR that waits for a `/release minor|major` comment. **Manual tagging is retired for this repository.**

## [1.0.3] - 2026-08-13

### Added
- **`platform-cookbook` recipe 11 — "Invariante als Zustand".** Documents how a uniqueness invariant that spans an aggregate is upheld without check-then-act: a first-writing Torwächter node plus a CAS-UPDATE, shown on the Statusaggregat/Fakturierung case and the Nummernkreis/Reservierung-with-Retry case.
- **`platform-workflow` — `responseStatus` derivation.** Describes how the routing status of the terminating node determines the status carried by the `DomainResponse`, so a Process author can predict the response shape from the graph.

## [1.0.2] - 2026-08-09

### Changed
- Dependencies: `php_codesniffer` bumped 3.13.5 to 3.13.6 (security advisory blocked every install).
- Docs: three outdated assurances in the generated-code contract corrected.
- Catalog: `jardistools/dbschema` removed from the catalog and skills.

## [1.0.1] - 2026-07-21

### Fixed
- Docs: `jardissupport/contract` renamed to `jardissupport/contracts`.

## [1.0.0] - 2026-07-21

### Added
- **New bundled skill `platform-usage`** (zone `post-active`). Covers the thin layer between Designer-generated Domain entry points and transport code: the 4-hop Api-Registry call chain, `MyApp` bootstrap lifetime per transport (HTTP / CLI / queue / worker), `DomainResponse` → HTTP status / CLI exit code mapping, and the forbidden-patterns list for controllers. Pairs with `platform-implementation` when shipping a service. Brought the bundle total to **7 skills** (v3); v4 then dropped it to **6** after `tools-definition` was retired.
- **Companion `examples/` directories for `schema-authoring` and `tools-definition`.** Full working MeterDevice artefacts (`schema-authoring/examples/Schema.yaml`; `tools-definition/examples/Counter/{Aggregate,Source,FieldMap,Lists}.yaml`) ship alongside the skill bodies. The skills reference them by relative path so the AI can consult a complete, Designer-accepted artefact instead of reconstructing one from the spec. Companion files are copied into consumer projects together with the `SKILL.md` (existing installer behaviour — it always recurses into each skill directory).
- **`AGENTS.md` for the plugin repo itself.** The plugin aggregates `AGENTS.md` from Jardis vendor packages — now ships its own so consumer projects also get the dev-skills context.
- **End-to-end Composer integration test** (`tests/Integration/E2E/PluginEndToEndTest.php`) that runs real `composer install` / `composer remove` against the plugin via path repository, with a fake vendor fixture for skill + AGENTS.md aggregation. Replaces mock-only assertions of the install/uninstall lifecycle.
- **Skill format validator** (`bin/validate-skills.php`, `make validate-skills`, CI job) that checks every bundled `SKILL.md` against `docs/SKILL-FORMAT.md`: required frontmatter fields, kebab-case name matching directory, valid `zone`, single-line description within word cap, presence of at least one `##`/`###` section heading, and length budget per zone. CI fails the build on any violation.
- **New bundled skill `rules-frontend` (bundle grown 9 → 10, 2026-06-28).** Stack-agnostic frontend review constitution covering five axes — component boundaries, state discipline, an e2e-heavy test pyramid, an accessibility minimum bar, and type-safety at the data boundary — the measuring stick a frontend architect or reviewer holds a UI plan or component against. The concrete UI framework arrives via the assignment, never from the constitution. Opt-in via `bundled-skills`; a `["rules-*"]` whitelist now selects all four rules skills. The `rules-*` prefix was already managed, so install / uninstall / sync needed no change.
- **Three new `platform-*` bundled skills (bundle grown 6 → 9, 2026-06-01).** Added for Persona C / D working on Designer-generated code: `platform-versioning` (ClassVersion resolution chain via `LoadClassFromExtensions` + the five-Leitsatz Versionierungs-Modell), `platform-workflow` (the Workflow-Engine routing API — six statuses, `WorkflowBuilder`, `WorkflowContext` slots — consumed by FlowDesigner-generated Use-Case orchestrators), and `platform-cookbook` (Phase-3 recipes, the troubleshooting table, and event transport via `<Agg>EventRouter.php`). All three are opt-in via `bundled-skills`; a `["platform-*"]` whitelist now selects all five platform skills. The `platform-*` prefix was already managed, so install / uninstall / sync needed no change.
- **Bundled skills configurable** via `composer.json` → `extra."jardis/dev-skills"."bundled-skills"`. Accepted values: `true` (all), `false`/absent (none), `["glob", ...]` whitelist shortcut, or `{"include": [...], "exclude": [...]}`. Patterns are shell globs via `fnmatch()`. Details in the [README](README.md#configuring-bundled-skills).
- **Sync behavior:** When the config is narrowed, the next `composer install` removes the deselected bundled skills from `.claude/skills/`, even if they were modified locally. Vendor skills and custom prefixes are left untouched.
- Invalid config values produce a console warning and fall back to the default; no abort.
- `AGENTS.md` user content preservation during install/uninstall. The managed block is replaced or removed in place; user content outside the markers is left untouched. An existing `AGENTS.md` without markers is backed up to `AGENTS.md.backup` on first install.
- Uninstall error paths throw `UninstallFailedException` instead of silent return values.
- Initial release of `jardis/dev-skills` — Composer plugin for automatic installation of Jardis skills and aggregated `AGENTS.md` in consumer projects.
- Discovery of `vendor/jardis*/*/.claude/skills/*/SKILL.md` and `vendor/jardis*/*/AGENTS.md`.
- 9 cross-package skills bundled: `plan-requirements`, `plan-data-discovery`, `plan-ddd-modeling`, `platform-implementation`, `rules-architecture`, `rules-testing`, `rules-patterns`, `tools-definition`, `tools-builder`.
- Uninstall handler: removes Jardis skills (prefix match `adapter-*`, `core-*`, `support-*`, `tools-*`, `plan-*`, `platform-*`, `rules-*`) and cleans up `AGENTS.md`; local skills without a Jardis prefix are kept.
- Maintainer script `bin/migrate-skills.php` for the one-time rollout into the Jardis package repositories (removes `.claude/` blanket rules from `.gitignore` and replaces them with granular entries).

### Changed
- **Bundle X-1 consistency pass.** Three pre-X-1 examples that survived earlier iterations are gone: (a) `platform-usage` §3 JSON envelope replaced with the actual `{"data": {"identifier": "…"}}` (Command) and `{"data": {"counter": {...}}}` (Query) shapes the generator emits; (b) `rules-testing` §6 assertion key changed from stale `counterIdentifier` to `identifier`; (c) `platform-implementation` Recipe 6 cleaned of invalid PHP pseudo-syntax, "Pillar 7" → V1 reference, and renderer file:line citations.
- **`platform-implementation` Werkzeugkasten index** (new §14) cross-references all 22 adapter-`*` / support-`*` / core-`*` / `tools-dbschema` skills. Persona C now has a single lookup for "I need cache / mail / HTTP / event-dispatcher etc." without guessing skill names. Plus eight Builder-wave refactors (X-2, X-3, F3.1, F3.6, Phase 5.1a, Phase 5.4) reflected as implementer-relevant consequences in §1 / §4 / §6 / §9 / Recipe 6, without leaking generator internals (M-1/M-2 and aggregateNS-removal stayed in the Builder repo only).
- **Skill format spec relaxed (`docs/SKILL-FORMAT.md` v3).** Hands-on iteration on the bundle showed that the prescriptive five-heading body template (`## When this skill applies`, `## What the AI does`, `## Output / Artefact`, `## Handoff`, `## References`) was too narrow for reference-heavy skills like `tools-definition` and `platform-implementation`, and that denser descriptions with multiple trigger terms fire more reliably than minimal one-liners. v3 drops the fixed heading template (skills now pick a topical numbered structure `### 1. …`), raises the description word cap from 30 to 60, and raises the `post-active` line budget from 400 to 550 to fit `platform-implementation`. All remaining invariants (frontmatter shape, kebab-case, zone, single-line description, at least one section heading, per-zone budget) stay enforced by `bin/validate-skills.php`. See `docs/SKILL-FORMAT.md` §4 and §5 for the details, `docs/PRD-skill-overhaul.md` for the postscript.
- **BREAKING — bundled skills reshaped (greenfield overhaul).** The plugin now ships **6 bundled skills** (down from 9 originally; 7 after v3 added `platform-usage`; 6 after v4 retired `tools-definition`). Redesigned around the four-persona axis (A / C / D in the bundle; E lives in the Builder repo) on a three-zone topology of Jardis development (Pre-Designer / Designer black box / Post-Designer). All six follow a unified format described in `docs/SKILL-FORMAT.md`. Background, scope, and acceptance criteria: `docs/PRD-skill-overhaul.md`. Phase plan: `docs/PLAN-skill-overhaul.md`.
  - **Removed:** `plan-requirements`, `plan-ddd-modeling`, `plan-data-discovery` (Pre-Designer planning is generic AI work and not Jardis-specific; data discovery is replaced by the focused `schema-authoring`).
  - **Removed (merged):** `tools-builder` — the non-trivial parts (per-aggregate directory layout, generated-vs-skeleton catalogue, Api-registry entry-point rule) are now §1 of `platform-implementation`. Reading generated PHP code is largely self-documenting; the reference skill was redundant.
  - **Added:** `schema-authoring` — guides the developer from "only an idea" to a complete `Schema.yaml` import-ready for the Jardis Designer.
  - **Rewritten:** `tools-definition` (now focused on the non-trivial vocabulary — `erm`/`depend`/`adopt`/`relates` hints, parameter binding — instead of restating the YAML format), `platform-implementation` (now: generated-baseline layout, ClassVersion v2/override mechanics, V1–V12 prohibitions, the seven implementation levels — pattern definitions and architecture rules moved to `rules-*`), `rules-architecture`, `rules-patterns`, `rules-testing` (rewritten in English, narrower triggers, no cross-skill duplication).
  - **Total content reduction:** ~3050 → ~880 lines across the bundle (~71% smaller) while improving trigger reliability and removing duplications.
- **Plugin recognises `schema-*` as a Jardis prefix** for install / uninstall / sync. The legacy `plan-*` prefix is still recognised by the uninstaller so old installations can be cleanly removed.
- **Skill format spec v4 + persona purity enforcement (`docs/SKILL-FORMAT.md` v4, 2026-05-23).** New mandatory `persona: A | C | D` frontmatter field, two new validator checks: (1) persona value whitelist (B/E rejected — those personas live outside the bundle), (2) generator-internals token ban in the body (`Render(`, `Stage(`, `PHPRenderer`, `\bIR\b`, `Build{Entities,Aggregates,Flow,PlatformFacade,IntegrationAggregate,IntegrationBC,IntegrationDomain}`, `internal/builder/`, `tools/builder/internal/`) — with Anchors-section whitelist so cross-references to builder-side material stay legal. `post-active` length budget bumped from 550 → 700 lines (`platform-implementation` Werkzeugkasten + Builder-wave-refactor entries needed the room). Background: PRD V4.1 / V4.4 / V4.5.
- **BREAKING:** Bundled skills are now opt-in. Before this version all 9 skills were always installed; now only with explicit config. Migration: `"extra": { "jardis/dev-skills": { "bundled-skills": true } }` restores the old behavior.

### Fixed
- **AGENTS.md aggregation now self-heals a duplicated managed block instead of bricking the install** (`AnalyzeAgentsMd::__invoke`). A consumer whose `AGENTS.md` had ended up with the managed block twice (nested `BEGIN BEGIN END END` or sequential `BEGIN END BEGIN END`, e.g. left behind by an earlier plugin version that appended instead of replacing) could never recover: `AnalyzeAgentsMd` threw `InstallFailedException` on anything but exactly one marker pair, so `composer install` aborted — and with it every CI job that runs `make install` first. The analyzer now treats the region from the **first** BEGIN to the **last** END as the managed region, and the orchestrator collapses it into a single fresh block on the next install; everything outside the markers is preserved. Only genuinely ambiguous corruption (BEGIN without END, END without BEGIN, or first BEGIN after last END) still throws. When a heal happens the plugin prints a notice (`io->write`, not an error) via a new `healedDuplicateBlock` flag carried through `AgentsMdAnalysis` → `AggregateAgentsResult` → `InstallReport` → `Plugin`. `AnalyzeAgentsMd` stays pure (no IO); `BuildManagedBlock` and `composePayload` are unchanged. The healing is idempotent (a second install leaves the file byte-identical). Regression tests in `AnalyzeAgentsMdTest` / `AggregateAgentsMdTest`; full requirement in `REQUIREMENT.md`.
- **AGENTS.md aggregation marker parser was too naive** (`AnalyzeAgentsMd::__invoke`). It used `substr_count`, so any inline mention of the marker string inside a vendor's AGENTS.md (e.g. as documentation) was counted as a marker pair and the file was reported as having "corrupt markers" — blocking AGENTS.md cleanup on `composer remove`. The parser now matches markers only when they stand alone on their own line. Caught by the new E2E test. Two new regression tests in `AnalyzeAgentsMdTest`.

### Removed
- **Bundled skill `tools-definition` retired (bundle slimmed from 7 → 6).** Per PRD §V4 (Persona overhaul, 2026-05-23), the bundle now targets four explicit personas (A Greenfield-Schema-AI, C Implementer-AI, D Application-Layer-Dev — Persona B "Designer-Companion" struck because the Jardis Designer has no AI hooks; Persona E "Builder-Dev" lives outside this bundle). The Aggregate / Source / FieldMap / Lists / Flow YAML vocabulary moved to `tools-builder-engine` in the Builder repo (Persona E). Schema YAML coverage was already inside `schema-authoring`. Consumers with `"bundled-skills"` configs referencing `tools-definition` or a `tools-*` whitelist that depended on it should drop the entry; the `tools-*` prefix is still managed (still used by `tools-dbschema`).

### Migration

If you were on a previous version with bundled skills enabled, on next `composer install`:
- The new 7 skills are installed (subject to your `bundled-skills` config).
- Old `plan-requirements`, `plan-ddd-modeling`, `plan-data-discovery`, `tools-builder` directories under `.claude/skills/` are **not** automatically removed because they are no longer part of the plugin's bundled set. Delete them manually if you want a clean state.
- A full `composer remove jardis/dev-skills` followed by reinstall removes all `plan-*`, `platform-*`, `rules-*`, `tools-*`, `schema-*` directories cleanly.
