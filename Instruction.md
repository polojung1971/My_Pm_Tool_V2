# Project Instructions & Manual

This document serves as the central manual for the web development template. It explains the file structure, usage commands, and **critical editing steps** for new projects.

## 📂 File Structure Overview

## 📂 File Structure Overview

### 1. Root Directories (Modern PHP Structure)
-   **`public/`**: **[WEB ROOT]** The public entry point.
    -   `index.php`: The main gateway file.
    -   `js/`: Client-side JavaScript.
    -   `css/`: Custom Stylesheets.
    -   `api/`: JSON Endpoints for AJAX/Fetch requests.
    -   Assets (Images, etc.) should live here.
-   **`src/`**: **[LOGIC]** Backend PHP code.
    -   `Security.php`: Security helpers.
-   **`templates/`**: **[VIEWS]** HTML/PHP visual templates.
    -   `master_layout.php`: The master design reference.
-   **`config/`**: Configuration files.

### 2. Documentation (in `MD PHP web template/`)
-   **`Instruction.md`**: (This File) Master Manual.
-   **`coding_standards.md`**: **[CRITICAL]** Rules for file length and coding style.
-   **`design_guideline.md`**: Color palette and design.
-   **`start_check.php`**: Setup verification script (in Root).

---

## 📏 Coding Standards
**Strictly enforced rules to keep code clean:**
1.  **File Size**: Max **300 lines** (Soft limit **200**).
2.  **Function Size**: Max **50 lines**.
3.  **Separation**: Logic in `src`, HTML in `templates`.

Refer to [`MD PHP web template/coding_standards.md`](MD%20PHP%20web%20template/coding_standards.md) for full details.

---

## 🛠️ "Tae Start" Command
**Before starting ANY development work**, run the following command in your terminal to ensure the environment is ready:

```bash
php start_check.php
```

**What it checks:**
1.  **Database Connection**: verfies credentials in `server_config.md` can connect to the DB.
2.  **Deployment Paths**: Checks if the SiteGround deployment folders exist.
3.  **Visual Status**: logic will output **Green Checks (✅)** for success and **Red Checks (❌)** for failures.

---

## ⚠️ EDIT FOR EVERY NEW PROJECT ⚠️

> [!IMPORTANT]
> The following sections **MUST** be reviewed and updated when you copy this template for a new project.

### 1. Project Description
**[EDIT THIS SECTION]**
*Current Project:* **Antigravity Template**
*Description:* A robust PHP template with Tailwind, Bootstrap, and Dark Mode.
*Goal:* To provide a standardized starting point for future web apps.

### 2. Server Configuration
**[Review `server_config.md`]**
Ensure the `server_config.md` file has the correct:
-   Database Name (`db...`)
-   User (`u...`)
-   Password
-   SSH Host/Port

### 3. Deployment Paths
**[EDIT IN `server_config.md` & Scripts]**
Verify the `rsync` or `scp` targets match your new domain/subdomain.
-   Old: `/home/customer/www/OLD_DOMAIN/public_html/`
-   **New:** `/home/customer/www/**YOUR_NEW_DOMAIN**/public_html/`

### 4. GitHub Setup
**[Run these commands if "Tae Start" shows Red Checks for GitHub]**

1.  **Initialize Git**:
    ```bash
    git init
    git add .
    git commit -m "Initial commit"
    ```
2.  **Connect to GitHub**:
    (Create a new repository on GitHub.com first, then run:)
    ```bash
    git remote add origin git@github.com:YOUR_USERNAME/YOUR_REPO_NAME.git
    git branch -M main
    git push -u origin main
    ```

---

## 🛡️ Security Requirements
-   **CSRF Tokens**: All forms must include a CSRF token.
    ```php
    require_once 'security.php';
    $csrf = new Security();
    // In form:
    echo '<input type="hidden" name="csrf_token" value="' . $csrf->getToken() . '">';
    ```
-   **Sanitization**: Always sanitize user inputs before DB insertion.
