# How to Get Google Service Account JSON

To use Google Drive integration with a Service Account, you need to create and download a Service Account JSON key from Google Cloud Console. Follow these steps:

## Step 1: Go to Google Cloud Console

-   Visit: https://console.cloud.google.com/

## Step 2: Select or Create a Project

-   Click the project dropdown at the top.
-   Select an existing project or create a new one.

## Step 3: Enable Google Drive API

-   In the left sidebar, go to "APIs & Services" > "Library".
-   Search for "Google Drive API" and click "Enable".

## Step 4: Create a Service Account

-   Go to "IAM & Admin" > "Service Accounts".
-   Click "Create Service Account".
-   Enter a name and description, then click "Create and Continue".
-   (Optional) Assign roles if needed, then click "Continue" and "Done".

## Step 5: Create and Download JSON Key

-   In the Service Accounts list, click your new service account.
-   Go to the "Keys" tab.
-   Click "Add Key" > "Create new key".
-   Select "JSON" and click "Create".
-   Download and save the JSON file securely (e.g., `storage/app/service-account.json`).

## Step 6: Share Folder with Service Account (if needed)

-   Copy the service account email (e.g., `your-service-account@your-project.iam.gserviceaccount.com`).
-   Share the target Google Drive folder with this email to grant access.

---

Next: [Get folder ID](../get-folder-id.md)
