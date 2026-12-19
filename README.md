[![Tests](https://github.com/granam/mautic-greek-vocative/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/granam/mautic-greek-vocative/actions/workflows/tests.yml?query=branch%3Amain)

# Greek vocative (κλητική) for Mautic 5, 6 and 7

Converts a first name in an email or in Dynamic Web Content to its Greek vocative: *Γιώργος* → *Γιώργο*.

| Plugin | Mautic        | PHP     | Install       |
|--------|---------------|---------|---------------|
| 5.0.x  | 5.2, 6.0, 7.x | 8.2–8.5 | Composer, zip |

The major version is the oldest Mautic it supports, the same in every vocative plugin. So there are no versions 1 to 4.

# Usage
Insert this shortcode around *some name* into an email template in your Mautic:
`[some name|vocative]`
- for example `[Γιώργος|vocative]` = `Γιώργο`
- or better example `[{contactfield=firstname}|vocative]`  
hint: use `CTRL+SHIFT+V` to insert copied text without formatting, also check the source code of your email template
for unwanted formatting
- names of women stay as they are, `[Μαρία|vocative]` = `Μαρία`. A family name of a man is converted too,
`[Γιάννης Παπαδόπουλος|vocative]` = `Γιάννη Παπαδόπουλε`, and so is *κύριος* before the name, `[κύριος Νίκος|vocative]`
= `κύριε Νίκο`
- names in capitals or without accents work too, `[ΓΙΩΡΓΟΣ|vocative]` = `ΓΙΩΡΓΟ`, but a family name in -ος needs its
accent to change, except one in -όπουλος
- a note in brackets is left out, `[Γιώργος (VIP)|vocative]` = `Γιώργο`, and so is one in square brackets
- formatting stays, `[<b>Γιώργος</b>|vocative]` = `<b>Γιώργο</b>`, but an alias replaces the name with its formatting
- you can use it even in the subject of your email
- it works also if Mautic sends emails in batches, as it does with Amazon SES, SparkPost or Mailjet
- the gender comes from *κύριος*, *κυρία* or an adjective such as *Αγαπητός*, else from the name, known or by its
ending, so a rare name can get the alias of the other gender. Names in the Latin script, such as *Giorgos*, are left
as they are and without an alias, because their gender is not known
- some names have two vocatives in use, *Μάρκο* and *Μάρκε*; the plugin gives the first
- do not use it in the address of a link if Mautic tracks clicks, the link would lead to an address without the name
- **always test your email before sending it to real people**

### Aliases
You can also set aliases to be used (and vocalized) instead of the name.
- `[{contactfield=firstname}|vocative(Αγαπητός κύριος,Αγαπητή κυρία,Αγαπητός φίλος)]` leads to
    - `Αγαπητέ κύριε` if `firstname` is male, let's say Γιώργος
    - `Αγαπητή κυρία` if `firstname` is female, for example Μαρία
    - `Αγαπητέ φίλε` if `firstname` is empty or has no letters
- an alias can not contain a comma, parentheses or square brackets
- if you omit one of the gender-dependent aliases, the original name is used
    - `[Γιώργος|vocative(,Αγαπητή κυρία)]` = `Γιώργο`
    - `[Μαρία|vocative(,For gentlemen only!)]` = `For gentlemen only!` (an alias ending with a non-letter is left untouched)

### More languages
Every vocative plugin based on the same [core](https://github.com/granam/mautic-vocative-core) understands
`vocative`, and also a shortcode with its own language. So you can use more of them in one Mautic:
- `[Γιώργος|vocative_el]` or `[Γιώργος|vocative(lang=el)]` is always Greek
- `[{contactfield=firstname}|vocative(lang={contactfield=preferred_locale})]` uses the language of the contact. Put aliases
before or after it, `vocative(Αγαπητός κύριος,Αγαπητή κυρία,lang=el)`
- `[Γιώργος|vocative]` uses the main language. Choose it in *Configuration* → *Vocative*, which you see only if you have more
than one vocative plugin. If you choose nothing, it is the default language of your Mautic. Without a plugin for it,
it is Czech, or else the first language by its code
- if you have no plugin for the language, the name is left as it is

If you want [Czech vocative](https://github.com/granam/mautic-czech-vocative) too, use its version 5.1 or newer. [Polish](https://github.com/granam/mautic-polish-vocative),
[Ukrainian](https://github.com/granam/mautic-ukrainian-vocative) and
[Lithuanian](https://github.com/granam/mautic-lithuanian-vocative) vocative work with it in any version. Czech 5.0
and older takes every `vocative` for itself, even though the major version is the same. Composer does not install them
together, but with a zip you have to watch it yourself.

# Install
The plugin contains the libraries it uses, nothing else is needed.

1. Add the plugin to your Mautic:
    - if you installed Mautic by Composer, run `composer require granam/mautic-greek-vocative-bundle:^5.0` in its directory
    - otherwise download `GranamGreekVocativeBundle-<version>.zip` from
    [releases](https://github.com/granam/mautic-greek-vocative/releases) and unzip it into the `plugins` directory of
    your Mautic, so you get for example `/var/www/mautic/plugins/GranamGreekVocativeBundle`
2. Clear the cache right after that by `php bin/console cache:clear`.
3. Log in to your Mautic as an admin, open the cogwheel menu in the right top corner and choose *Plugins*.
4. Click *Install/Upgrade Plugins*. You should see a new plugin *Greek vocative*.

If you installed Mautic by `mautic/recommended-project` or use its official Docker image, the directory `plugins`
mentioned here is inside `docroot`.

## Uninstall
1. Remove the `[…|vocative]` shortcodes from your emails and Dynamic Web Content, otherwise people will see them as they are.
2. Run `composer remove granam/mautic-greek-vocative-bundle`, or delete `plugins/GranamGreekVocativeBundle` if you used
the zip.
3. Clear the cache by `php bin/console cache:clear`.
4. Click *Install/Upgrade Plugins* in *Plugins*, Mautic then stops listing the plugin.

## Troubleshooting
If any error happens, first of all, have you **deleted the cache**?

Otherwise check the logs for what happened:
1. they are in the `var/logs` directory of your Mautic
2. or, if they are more fatal or Mautic just does not catch them (error 500), see your web-server logs

# Development
You need only Docker, git, unzip and `make`.
- `make ci` runs everything: unit tests and PHPStan on the lowest and highest supported versions, and real emails
and Dynamic Web Content from a real Mautic 5.2, 6 and 7 with the plugin installed from the zip and by Composer
- `make help` lists the single steps
- `Core`, `Library` and `Translations` are copies made by `make library`, change their sources instead

# Credits
- Greek vocatives and genders are from [granam/greek-vocative](https://github.com/granam/greek-vocative), with the
names of [el-name-tools](https://github.com/dsouflis/el-name-tools) by Dimitrios Souflis (MIT), see
[Library/LICENSE](Library/LICENSE)
- the plugin comes from [Czech vocative](https://github.com/granam/mautic-czech-vocative), where you find its other authors
and sponsors
