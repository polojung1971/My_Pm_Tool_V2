# Server Configuration: mypmtool.com

**Keep this file private.** It contains specific credentials for the `mypmtool.com` project.

## Database (SiteGround MySQL)
- **Hostname:** `mypmtool.com` (or `localhost` if running on-server)
- **Database Name:** `dbdttns63bnpyl`
- **Port:** `3306`
- **Username:** `u0ovxey1zvsj9`
- **Password:** `IJ#$23s_2home`
- **Remote Access IP:** Verified for `173.67.1.193`

## SSH / SFTP Access
- **SSH Host:** `ssh.mypmtool.com`
- **SSH Port:** `18765`
- **SSH User:** `u2187-mgcznjwkbwvl`
- **SSH Key:** `id_ed25519` (Configured in local `~/.ssh/`)

## Deployment Paths
- **Live Site:** `/home/customer/www/mypmtool.com/public_html/`
- **Test Site:** `/home/customer/www/test.mypmtool.com/public_html/`

## Quick Connections
**Connect via SSH:**
```bash
ssh -p 18765 u2187-mgcznjwkbwvl@ssh.mypmtool.com
```

**Connect via Database Client:**
Use credentials above. Ensure your current IP is whitelisted in SiteGround > Site Tools > MySQL > Remote.
