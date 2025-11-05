# Google Drive Setup – Read Before You Start

Before using this demo, please ensure you have set up your Google Drive credentials correctly. Follow the official tutorials below for a smooth configuration process:

-   For **OAuth Client Secret/Client ID** setup, read:
    -   [docs/OAuth/1-get-client-secret-and-client-id.md](docs/OAuth/1-get-client-secret-and-client-id.md)
    -   [docs/OAuth/2-get-refresh-token.md](docs/OAuth/2-get-refresh-token.md)
-   For **Service Account** setup, read:
    -   [docs/ServiceAccount/1-get-service-account-json.md](docs/ServiceAccount/1-get-service-account-json.md)

These guides provide step-by-step instructions to obtain the required credentials and configure your environment for Google Drive integration.

# Laravel Google Drive Extension – Demo Project

> **Demo & Example Usage for [`uraymr/laravel-googledrive-ext`](https://github.com/uraymr/laravel-googledrive-ext)**

---

## 🚀 About This Project

This repository is a minimal demo/example project showing how to use the `uraymr/laravel-googledrive-ext` package in a Laravel 12 application. It is intended for learning, testing, and reference purposes.

You can explore and try various Google Drive operations via the provided routes, making it easy to understand and experiment with the package features.

---

## 🧩 Demo Features

The following routes demonstrate the main features of the package:

| HTTP Method | Route                              | Description                      |
| ----------- | ---------------------------------- | -------------------------------- |
| GET         | `/gdrive/health`                   | Check Google Drive connection    |
| GET         | `/gdrive/list-files`               | List files/folders in root       |
| GET         | `/gdrive/upload-file`              | Upload a small text file         |
| GET         | `/gdrive/upload-file-stream`       | Upload large files (stream)      |
| GET         | `/gdrive/read-file-content`        | Read small file content          |
| GET         | `/gdrive/read-file-content-stream` | Read large file content (stream) |
| GET         | `/gdrive/delete-file`              | Delete a file                    |
| GET         | `/gdrive/rename-file`              | Rename a file                    |
| GET         | `/gdrive/copy-file`                | Duplicate a file                 |
| GET         | `/gdrive/check-exists`             | Check if file/folder exists      |
| GET         | `/gdrive/create-directory`         | Create a new folder              |
| GET         | `/gdrive/delete-directory`         | Delete a folder and its contents |
| GET         | `/gdrive/download-file-to-local`   | Download Drive file to local     |
| GET         | `/gdrive/preview-file`             | Preview supported files          |

---

## 🛠️ Getting Started

1. Install dependencies:
    ```bash
    composer install
    npm install
    ```
2. Configure Google Drive credentials in `.env` and `config/filesystems.php`.
3. Run migrations:
    ```bash
    php artisan migrate
    ```
4. Start the server:
    ```bash
    php artisan serve
    ```
5. Access demo routes in your browser.

---

## 📦 Package Reference

This demo uses:
[`uraymr/laravel-googledrive-ext`](https://github.com/uraymr/laravel-googledrive-ext)
for seamless Google Drive integration in Laravel.

For detailed documentation, visit the package repository.

---

## 🤝 Contributing & Discussion

Contributions, feedback, and discussions are highly welcome! If you discover any bugs, have suggestions, or would like to propose improvements, please feel free to open an issue or submit a pull request. You may also reach out directly for further discussion. Your input is greatly appreciated to help improve this demo project.
