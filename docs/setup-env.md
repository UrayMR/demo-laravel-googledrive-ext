# Setting Up .env for Google Drive Integration

Before configuring your `.env` file, make sure you have completed one of the following authentication steps:

-   [**OAuth 2.0 Flow** (recommended for user-based access)](OAuth/1-get-client-secret-and-client-id.md)
-   [**Service Account Setup** (recommended for server-to-server access)](ServiceAccount/1-get-service-account-json.md)

## Example .env Configuration

### For OAuth 2.0

```env
GOOGLE_DRIVE_CLIENT_ID=your-client-id
GOOGLE_DRIVE_CLIENT_SECRET=your-client-secret
GOOGLE_DRIVE_REFRESH_TOKEN=your-refresh-token
GOOGLE_DRIVE_FOLDER_ID=your-folder-id
```

### For Service Account

```env
GOOGLE_SERVICE_ACCOUNT_JSON=storage/app/service-account.json
GOOGLE_DRIVE_FOLDER_ID=your-folder-id
```

-   Place your service account JSON file in the specified path (e.g., `storage/app/service-account.json`).

---

Next: [Set up config filesystems](setup-config-filesystems.md) | Back: [Get folder id](get-folder-id.md)
