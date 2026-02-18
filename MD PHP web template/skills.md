# SiteGround Deployment Skills Guide

This document is a **generic guide** for deploying PHP applications to SiteGround.
> **Note:** For specific project credentials (database names, passwords, paths), refer to the project-specific `server_config.md` file.

## 1. Database Connection

### How to Find Your Credentials
1.  **Host:** Usually the site domain (e.g., `example.com`) or `localhost` if running on the server.
2.  **Database Name:** Found in **Site Tools > MySQL > Databases**.
3.  **User:** Found in **Site Tools > MySQL > Users**.
4.  **Remote Access:** Ensure your current IP is whitelisted in **Site Tools > MySQL > Remote** if connecting from your local machine.

### Python Connection Template
```python
import mysql.connector

# Load these values from environment variables or a secure config file
config = {
    'user': 'YOUR_DB_USER',
    'password': 'YOUR_DB_PASSWORD',
    'host': 'YOUR_DB_HOST',
    'database': 'YOUR_DATABASE_NAME',
    'port': 3306
}

try:
    connection = mysql.connector.connect(**config)
    if connection.is_connected():
        print("Successfully connected to the database")
except Exception as e:
    print(f"Error: {e}")
```

## 2. Website Deployment (SSH/SCP)

We use **SSH** (Secure Shell) or **SCP** (Secure Copy) to deploy files securely.

### Prerequisites (Check `server_config.md`)
- **SSH Host:** Your domain or SiteGround IP.
- **SSH Port:** `18765` (Standard for SiteGround).
- **SSH User:** Your cPanel/Site Tools username.
- **SSH Key:** Ensure your public key (`id_ed25519.pub`) is imported in **Site Tools > Devs > SSH Keys Manager**.

### Quick Deployment Commands

**Deploy Single File (`index.php`):**
```bash
# Syntax: scp -P [PORT] [FILE] [USER]@[HOST]:[DESTINATION_PATH]
scp -P 18765 index.php USER@HOST:/home/customer/www/YOUR_DOMAIN/public_html/
```

**Deploy Entire Project (Rsync):**
```bash
rsync -avz -e "ssh -p 18765" . USER@HOST:/home/customer/www/YOUR_DOMAIN/public_html/
```

### Path Conventions
- **Live Site:** `/home/customer/www/[YOUR_DOMAIN]/public_html/`
- **Subdomain:** `/home/customer/www/[SUBDOMAIN_NAME]/public_html/`
