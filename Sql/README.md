# Lumen accounts on XAMPP

Start Apache and MySQL in XAMPP. The app uses lumen on 127.0.0.1 with the local settings in config/config.php. This workstation has already been migrated.

For an empty installation, import either signup.sql or login.sql once in phpMyAdmin. Both define the same users table. If a users table already exists, back it up and compare its columns first. CREATE TABLE IF NOT EXISTS leaves an old table unchanged.

To transfer existing accounts to another machine, export lumen privately from phpMyAdmin and restore that database. Keep database backups outside the website and Git. The current JSON files omit passwords and cannot restore credentials.

## Original JSON imports only

Sql/import.php is a one-time command-line importer for the original files containing passwords. With signups offline, back up the originals privately, prepare an empty database and run `C:\xampp\php\php.exe Sql\import.php` from the project root. The importer checks each login and ID before replacing the three account files. Do not rerun it on the new JSON exports.

Two original students share an email. The importer gives the second record a separate legacy_slot. New signups always use slot zero, so MySQL rejects duplicate signups. Login checks the matching hashes to find the correct ID. The signup_file column preserves the original file grouping. Only adminProfile.json determines admin access.

## Checking changes

Create a student or teacher through Lumen. Check the new ID in lumen.users, data/login.json, data/userSignup.json and data/profiles.json. An ordinary login leaves the files unchanged. An export failure returns success with jsonUpdated set to false. Restore write access to data and the next successful signup rebuilds all three account exports. Changes made directly in phpMyAdmin appear only on a later rebuild. Profile edits stay in profiles.json.
