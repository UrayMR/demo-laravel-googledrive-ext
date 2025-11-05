# How to Get Google OAuth Refresh Token

After obtaining your Client ID and Client Secret, follow these steps to get a refresh token for Google Drive API access:

## Prerequisites

-   You have set up your Client ID and Client Secret in the Google Cloud Console.
-   Your Laravel app is configured with these credentials in the `.env` file.

## Steps

1. **Set Up Redirect URI**

    - Make sure your OAuth client in Google Cloud Console has a redirect URI to `https://developers.google.com/oauthplayground`.

2. **Initiate OAuth Flow**

    - Direct your browser to the following URL (replace with your actual client ID and redirect URI):
        ```
        https://accounts.google.com/o/oauth2/v2/auth?client_id=**YOUR_GOOGLE_DRIVE_CLIENT_ID**&redirect_uri=https://developers.google.com/oauthplayground&response_type=code&scope=https://www.googleapis.com/auth/drive&access_type=offline&prompt=consent
        ```
    - Example:
        ```
        https://accounts.google.com/o/oauth2/v2/auth?client_id=1234567890-abc.apps.googleusercontent.com&redirect_uri=https://developers.google.com/oauthplayground&response_type=code&scope=https://www.googleapis.com/auth/drive&access_type=offline&prompt=consent
        ```
    - Log in and authorize the app. You will be redirected to `https://developers.google.com/oauthplayground` with a `code` parameter.

3. **Exchange Authorization Code for Tokens**

    - Click the "Exchange authorization code for tokens" button.
    - You will receive access and refresh tokens.
    - Save the refresh token.

---

Next: [Get Folder ID](../get-folder-id.md) | Back: [Get Client ID and Secret](1-get-client-secret-and-client-id.md)
