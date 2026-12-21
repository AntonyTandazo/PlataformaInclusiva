# Student journey
Branch feature/conecta-aprendizaje · baseline 972ecf5 · local work units, ask-on-risk · Docker php artisan test
Forecast 200 authored lines. Existing published lessons offer 91 XP.
## Specs
S1 “verifica que ya tengas acceso a Engram” — resolve project and read context.
S2 “la corrección del registro” — prevent a stale verification redirect after registration, retain signed-link ownership and selected lessons.
S3 “los ejercicios de señas” — enable all three introductory lessons, retry and award once. Comprehension only until community validation.
S4 “el equilibrio de los XP y las evoluciones del lobo” — keep earned rewards and 50 XP milestone, make all stages reachable.
## Tasks
T1 S1 inline done · Codex MCP context returned plataformalenguajeinclu.
T2 S3 inline 0b43eb3 + 7ac5215 approved, acknowledged · existing Study question format.
T3 S4 inline 4310c3f high, approved and acknowledged · depends on T2 total.
T4 S2 inline 5d9dd8f high, approved and acknowledged · independent verification for auth, risk item 2.
## Log
L1 Dale, cholo, verifica que ya tengas acceso a Engram y retomemos el proyecto donde nos quedamos. Vamos con la corrección del registro, los ejercicios de señas y el equilibrio de los XP y las evoluciones del lobo.
L2 Each edit is bounded and small. Track separate deliveries across sessions. Keep existing local edits out of commits.
L3 RED: stale URL, missing practice, stale stage and level 1 at 20 XP. GREEN: 31 tests / 211 assertions. Added regression coverage for registration returning to a lesson and refreshing legacy content. Risk: item 2 (registration), item 1 (existing practice and pet settings), item 3 (level formula).
L4 32 focused tests / 218 assertions. Independent Docker suite 115 tests / 520 assertions. Pint 11 files. Local seed check 1 question each, 8+8+12 XP, stages 0/50/70/91. T2 131 authored lines. Review preflight required explicit exclusion of unrelated untracked files.
L5 R4-001: editor publication reproduced then protected by atomic payload comparison. Risk item 4. 6 tests / 62 assertions and 116 / 524 full suite passed. Native approval acknowledged. Non-blocking R2-001 and R3-001. 170 authored lines through 7ac5215.
L6 4310c3f adds 50 changed lines (220 cumulative). T4 verified, commit pending.
L7 XP review approved. Informational R2-001 and R3-001 on tests. T4 risk item 2, stale verification and selected lesson independently verified.
L8 5d9dd8f, 49 changed lines (269 cumulative). All feature code committed locally.
L9 Registration review approved and acknowledged. All four tasks complete. Local branch only. Docker regression suite 116 tests / 524 assertions. No browser rerun after the fixes.
