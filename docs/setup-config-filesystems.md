# Configuring `config/filesystems.php` for Google Drive

After setting up your `.env` file, you need to configure Laravel's filesystem to use Google Drive via the `uraymr/laravel-googledrive-ext` package.

## Step 1: Add Google Drive Disk Configuration

Open `config/filesystems.php` and add a new disk inside the `disks` array:

### For OAuth 2.0

```php
'google' => [
    'driver' => 'google',
    'client_id' => env('GOOGLE_DRIVE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_DRIVE_CLIENT_SECRET'),
    'refresh_token' => env('GOOGLE_DRIVE_REFRESH_TOKEN'),
    'folder_id' => env('GOOGLE_DRIVE_FOLDER_ID', 'root'),
],
```

### For Service Account

```php
'google' => [
    'driver' => 'google',
    'service_account' => env('GOOGLE_SERVICE_ACCOUNT_JSON', storage_path('app/google-service-account.json')),
    'folder_id' => env('GOOGLE_DRIVE_FOLDER_ID', 'root'),
],
```

## Step 2: Set Default Filesystem Disk (Optional)

If you want Google Drive to be the default disk, set:

```php
'default' => env('FILESYSTEM_DISK', 'google'),
```

## Step 3: Usage Example

You can now use the Google Drive disk in your Laravel code:

```php
Storage::disk('google')->put('example.txt', 'Hello, Google Drive!');
```

---

Back: [Setup env](setup-env.md)

Your Laravel application is now configured to use Google Drive as a filesystem storage!
