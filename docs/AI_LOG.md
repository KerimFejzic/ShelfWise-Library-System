# AI usage log

## Milestone 1 — 25 October 2026
**Tool:** ChatGPT (GPT-6).
**Purpose:** Reviewed the project requirements and three supplied labs; planned a new library project; suggested a repository name, folder structure, static HTML/CSS/JS SPA, draft ERD and project documentation.
**Representative prompts:**
- “Redo Milestone 1 from my previous Library Management System, but stay within the material taught in Labs 01–03.”
- “Give the project a new repository name and make the M1 requirements complete.”

**Review before submission:** Open the SPA, test navigation and forms visually, verify the ERD and relationships, and edit text/design as needed. Understand the code before defending it.

**At least two actual AI mistakes and fixes (complete honestly after reviewing the output):**
1. Mistake observed: [Describe an actual issue you found, if one occurs]. How detected: [Your test/review]. Fix: [What you changed].
2. Mistake observed: [Describe a second actual issue you found, if one occurs]. How detected: [Your test/review]. Fix: [What you changed].

Do not submit invented mistakes. If you have not yet found two, keep testing and record real issues and fixes.


## Milestone 2 — 1 November 2026
**Tools:** ChatGPT (GPT-6) assisted with merging the Milestone 1 starter and Milestone 2 DAO add-on, writing a reusable CRUD verification script and documentation. Verify all generated files against Lab 03 before submission.

**Representative user request:** “Give whole project with everything implemented for milestone 2 with all requirements.”

**Local verification to record:**
- PHP syntax checking: [result after running `php -l`]
- SQL import into MySQL: [actual result]
- `test_dao.php`: [actual result]
- `test_crud.php`: [actual result]

**Two real AI issues and fixes (complete after your own review; do not invent results):**
1. Issue: [what you found] / How noticed: [actual check] / Fix: [what you changed]
2. Issue: [what you found] / How noticed: [actual check] / Fix: [what you changed]


## Milestone 3 — AI assistance (complete and verify before submission)
- **Tool used:** ChatGPT GPT-6.
- **Task:** Used uploaded Labs 04, 05, 06 and prior ShelfWise source to draft a service layer, FlightPHP REST API, Swagger/OpenAPI attribute classes, Open Library ISBN lookup and test instructions.
- **Automated checks:** PHP syntax and archive checks performed by assistant. **Local Apache/Composer/Swagger/MySQL API testing has NOT yet been completed by the assistant.**
- **Your actual test results:** [fill in exact route URLs, response status codes and examples after testing].
- **Actual AI error 1 and fix:** [only write an issue you truly observed and how you corrected it].
- **Actual AI error 2 and fix:** [only write a second genuine issue and fix].

## Milestone 4 — draft disclosure

Used ChatGPT to draft JWT authentication, role checks, logging, the AJAX frontend integration and a local startup guide based on course labs. **Verify and update this entry with your actual work and the results of your own testing before submitting.**

AI correction 1: earlier Open Library service rejected a valid HTTPS response; confirmed with standalone `file_get_contents` test and replaced the custom response parsing.

AI correction 2: an earlier sample curl command had Windows PowerShell quoting problems; solved by switching to PowerShell `Invoke-RestMethod` with `ConvertTo-Json`.

The generated Milestone 4 code must be reviewed and tested in the real environment.
