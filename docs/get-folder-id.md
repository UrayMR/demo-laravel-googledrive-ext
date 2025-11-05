# How to Get Google Drive Folder ID

To work with a specific folder in Google Drive, you need its unique Folder ID. Here’s how to find it:

## Prequisites

-   You are using the Google Account that has access to the folder.
-   You are using the Google Account that you set up for the project from the [OAuth Step](OAuth/1-get-client-secret-and-client-id.md) or [Service Account Step](ServiceAccount/1-get-service-account-json.md)

## Steps

1. **Open Google Drive**
    - Go to https://drive.google.com/
2. **Navigate to the Folder**
    - Find and open the folder you want to use.
3. **Copy the Folder ID from the URL**
    - The URL will look like:
        ```
        https://drive.google.com/drive/folders/<FOLDER_ID>
        ```
    - `<FOLDER_ID>` is the string after `/folders/` in the URL.
    - Example:
        ```
        https://drive.google.com/drive/folders/1A2B3C4D5E6F7G8H9I
        ```
        The Folder ID is `1A2B3C4D5E6F7G8H9I`.

---

Next: [Set up .env](set-up-env.md)
