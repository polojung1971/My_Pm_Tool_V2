# Antigravity PHP Coding Standards

To ensure maintainability and prevent "spaghetti code," all projects based on this template must adhere to the following rules.

## 1. File Length Limits

> [!IMPORTANT]
> **Rule: Keep files short and focused.**

-   **Soft Limit**: **200 lines**.
    -   If a file exceeds 200 lines, consider refactoring or splitting it.
-   **Hard Limit**: **300 lines**.
    -   Files SHOULD NOT exceed 300 lines. Exceptions require specific justification in the file header.

## 2. Function & Method Length

-   **Limit**: **50 lines** per function.
-   **Reasoning**: Functions should do one thing well. If it's longer than 50 lines, it's likely doing too much. Extract logic into helper functions.

## 3. Directory Structure Rules

-   **`public/`**: **Web Root**. Only putting files here that need to be accessed by the browser (index.php, css, js, images).
-   **`src/`**: **Logic**. PHP classes, business logic, and helper functions go here.
-   **`templates/`**: **Views**. HTML files and PHP presentation templates.
-   **`config/`**: **Configuration**. Database credentials, API keys (use `.env` or excluded files for secrets).

## 4. Separation of Concerns

-   **Logic vs. View**: Do not mix complex PHP logic inside HTML templates.
    -   *Bad*: Writing a SQL query inside a `<div class="...">`.
    -   *Good*: Calculate data in `src/`, pass variables to `templates/`.

## 5. Security

-   **CSRF**: Always use the `Security` class to generate tokens for forms.
-   **Sanitization**: Never trust user input. Use `htmlspecialchars()` on output.

## 6. API & JavaScript

-   **API Endpoints (`public/api/`)**:
    -   MUST return JSON: `header('Content-Type: application/json');`
    -   MUST be concise and handle errors gracefully.
-   **JavaScript (`public/js/`)**:
    -   Do not write inline JS in HTML files (except for quick toggles or config).
    -   Keep logic in external `.js` files.
