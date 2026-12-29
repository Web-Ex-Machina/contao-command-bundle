# CHANGELOG

## 2.0.0 - 2026-12-29

### Breaking changes
- Composer package renamed from `webexmachina/contao-command-bunde` to `webexmachina/contao-command-bundle`
- `CommandExecutor` service and `contao:command` console command removed

### Added
- Command list read from the installation (all visible commands, grouped by namespace)
- Form built from each command's arguments and options
- Confirmation required for sensitive commands (restore, migrate, password, drop, delete, SQL...)
- Exit code shown with the output
- Unit tests (PHPUnit)

### Fixed
- Commands now run from a POST request checked against the Contao request token (CSRF)
- "debug fragments" and "debug router" did not run (extra space in the command name)
- `router:match` could not get its path argument
- Backend menu label and title are translated

### Removed
- Unused `CommandExecutor` service and `contao:command` console command
- Empty settings DCA and language files

## 1.0.0 - 2025-06-02

### Added
- Initial release of the Contao Command Bundle
- Backend interface for running Symfony and Contao console commands
- Admin-only access for security
- Support for various command categories:
  - System Information (about)
  - Cache Management (clear, warmup)
  - Contao-specific Operations (symlinks, resize-images)
  - Debug Commands for various components
  - Environment and Configuration Tools

### Requirements
- PHP 8.2 or higher
- Contao 5.x
