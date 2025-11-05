# How to Get Google OAuth Client ID and Client Secret

Follow these steps to obtain your Client ID and Client Secret from Google Cloud Console:

1. **Go to Google Cloud Console**

    - Visit: https://console.cloud.google.com/

2. **Create or Select a Project**

    - Click the project dropdown at the top.
    - Select an existing project or click "New Project" to create one.

3. **Enable Google Drive API**

    - In the left sidebar, go to "APIs & Services" > "Library".
    - Search for "Google Drive API" and click "Enable".

4. **Configure OAuth Consent Screen**

    - Go to "APIs & Services" > "OAuth consent screen".
    - Choose "External" for user type (if needed).
    - Fill in required fields (App name, User support email, Developer contact info).
    - Save and continue.

5. **Create OAuth Credentials**

    - Go to "APIs & Services" > "Credentials".
    - Click "Create Credentials" > "OAuth client ID".
    - Choose "Web application" as the application type.
    - Set a name (e.g., "Laravel Google Drive").
    - Add authorized redirect URIs -> `https://developers.google.com/oauthplayground`.
    - Click "Create".

6. **Get Client ID and Client Secret**

    - After creation, a dialog will show your Client ID and Client Secret.
    - Save the Client ID and Client Secret in a secure location or download the json file.

---

Next: [Get Refresh Token](2-get-refresh-token.md)
