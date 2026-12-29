# Contao Command Bundle

This Bundle adds in the Contao 5 backend a simple interface that allows administrators to run various Symfony and Contao console commands directly from the admin panel without needing command-line access.

> [!WARNING]
> This bundle is not compatible with Contao 4

## Features

- Run common Contao and Symfony commands with a simple click
- Interface integrated into the Contao backend
- Restricted to administrators for security
- Lists every console command of your installation
- Form for each command's arguments and options
- Confirmation step for sensitive commands

## Requirements

- PHP 8.2 or higher
- Contao 5.x

## Installation

### Via Composer

```bash
composer require webexmachina/contao-command-bundle
```

### Manual Installation

1. Download the bundle from the [GitHub repository](https://github.com/Web-Ex-Machina/contao-command-bundle/)
2. Extract the ZIP file
3. Move the files to the `vendor/webexmachina/contao-command-bundle` directory in your Contao installation

### Managed Contao Installation (recommended)

It’s recommended to install the bundle directly via the Contao Manager.

## Usage

1. Log in to the Contao backend as an administrator
2. Click on "Commands" in the main menu 
3. Select the command you want to run from the dropdown list and click "Choose"
4. Fill in its arguments and options, confirm if asked, and click "Run"
5. The command output and exit code are displayed in the browser

## Available Commands

The list is read from your installation: every visible console command (Contao, Symfony and other bundles) shows up, grouped by namespace. New commands appear on their own.

- Arguments and options are built from each command's definition, so commands such as `router:match` or `debug:dca` get their own fields.
- Commands run non-interactively, from a POST request checked against the Contao request token.
- Sensitive commands (restore, migrate, password, drop, delete, SQL...) ask for a confirmation before they run.

## Contributing

Contributions are welcome! If you'd like to contribute, please:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

For bug reports and feature requests, please use the [issue tracker](https://github.com/Web-Ex-Machina/contao-command-bundle/issues).

## License

This bundle is licensed under the Apache License 2.0. See the [LICENSE](LICENSE) file for more information.
