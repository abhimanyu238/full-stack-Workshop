# LearnNest - Week 4 (Resource CRUD)

Built on Week 2 (LearnNest page, `functions.php`) and Week 3 (Course, Level, Resource, ResourceType tables).
Main table: **Resource**. Each resource can belong to a **Course** (optional) and has a **Type**.

## Before you run it
1. Your Week 2 `site.css` and `images/` folder are already included.
2. In phpMyAdmin, run `setup.sql` once (adds `ResourceImage` to the Resource table).
3. Open `config.php` and replace `your_password` with the password from your login email.
4. Terminal 1 (keep open): `ssh -p 50222 -N -L 3307:127.0.0.1:3306 np03cs4a250104@fullstack.heraldcollege.edu.np`
5. Terminal 2, inside this folder: `php -S localhost:8000`, then open http://localhost:8000
6. Check `db-test.php` shows "Connected", then delete `db-test.php`.

## Upload
`scp -P 50222 -r . np03cs4a250104@fullstack.heraldcollege.edu.np:~/workshops/week4/`

## Files
| File | Job |
|---|---|
| config.php / connect.php | settings (git-ignored) and the one PDO connection |
| index.php | list, search, type filter, pagination, courses from DB |
| add.php / edit.php / delete.php | create, update, delete (delete uses a POST confirm page) |
| resource_form.php | the form shared by add and edit |
| validate.php | server-side validation and secure image upload |
| functions.php | Week 2 functions (unchanged) + `canEmbed()` |
| header.php / footer.php | shared LearnNest header and footer |
| crud.css | styles for the new parts (loaded after site.css) |

## Week 5 (user accounts)
1. Run `users.sql` once in phpMyAdmin, only if you have no accounts table.
2. New files: `session_config.php`, `register.php`, `login.php`, `auth_check.php`, `logout.php`.
3. `add.php`, `edit.php` and `delete.php` need a login.
4. Upload from inside `workshop`:
   `scp -P 50222 -r . np03cs4a250104@fullstack.heraldcollege.edu.np:~/workshops/week5/`
