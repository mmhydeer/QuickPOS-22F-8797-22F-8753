# QuickPOS — CS4002 Semester Project

A responsive PHP-based marketing landing page for **QuickPOS**, built and managed using Agile Scrum practices in Jira, a reviewed GitHub branch/PR workflow, and automated CI checks with GitHub Actions.

## Group Information

- **Course:** CS4002 Fundamentals of Software Project Management (FAST-NUCES CFD)
- **Instructor:** Ms. Maham Saleem
- **Group ID:** `22F-8797-22F-8753`
- **Members:**
  - **22F-8797** — Muhammad Mustafa Haider (`f228797@cfd.nu.edu.pk`, GitHub: `@mmhydeer`)
  - **22F-8753** — Ahsan Elahi

## Project Purpose

Deliver a modern, responsive QuickPOS landing page (not a full POS system) showcasing:
1. **Navigation & Header** with brand mark, section links, mobile menu, and Sign Up CTA.
2. **Hero Section** with headline, value proposition, CTAs, and an interactive POS register mockup.
3. **Features Section** covering Smart Inventory Control, Live Sales Analytics, Customer Loyalty & CRM, and Hardware/Cloud Integrations.
4. **Pricing Section** featuring Basic, Pro, and Enterprise tiers with Monthly/Annual toggle and plan inquiry pre-fill.
5. **Contact Section** powered by server-side PHP validation (`POST` method, required fields, `FILTER_VALIDATE_EMAIL`, understandable error display, and redirect to `thank-you.php`).
6. **Footer** with copyright notice, navigation links, and social links.

## Technologies Used

- **Backend:** PHP 8.3 (built-in dev server, server-side validation, PHP sessions)
- **Frontend:** Semantic HTML5, custom responsive CSS3, Vanilla JavaScript
- **Testing:** Standalone PHP assertion suite (`tests/ContactValidationTest.php`)
- **Project Management:** Atlassian Jira Software (Scrum Board, Epics, Stories, Tasks, Subtasks, Bugs, 2 Sprints)
- **Version Control & CI:** Git, GitHub, GitHub Actions (`.github/workflows/ci.yml`)

## Local Setup & Run Instructions

1. Ensure **PHP 8.2+** is installed (`php -v`).
2. Clone the repository and navigate into the project root:
   ```bash
   cd QuickPOS-22F-8797-22F-8753
   ```
3. Start the built-in PHP development server:
   ```bash
   php -S localhost:8000
   ```
4. Open [http://localhost:8000](http://localhost:8000) in your browser.
   - No database, external mail server, or authentication is required.

## Testing & CI Instructions

- **Syntax lint all PHP files locally (PowerShell):**
  ```powershell
  Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
  ```
- **Run automated contact-form tests locally:**
  ```bash
  php tests/ContactValidationTest.php
  ```
- **Continuous Integration (GitHub Actions):**
  - Defined in `.github/workflows/ci.yml`.
  - Runs automatically on pushes to `main`, `feature/**`, and `bugfix/**`, and on Pull Requests targeting `main`.
  - Executes `php -l` on every `.php` file and runs `php tests/ContactValidationTest.php`, failing the build on any syntax or assertion error.

