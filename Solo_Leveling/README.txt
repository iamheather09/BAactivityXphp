SOLO LEVELING PHP PROJECT

FOLDER STRUCTURE
- login.php
- register.php
- logout.php
- style1.css
- includes/session.php
- includes/validation.php
- Activity2/index.php
- Activity2/style.css

RUN WITH XAMPP
1. Extract this folder into XAMPP's htdocs directory.
2. Start Apache.
3. Visit http://localhost/SoloLeveling_PHP/register.php
4. Register, then log in with the same email and password.
5. Successful login opens Activity2/index.php.
6. Use Logout to end the session.

PHP FEATURES
- PHP sessions
- POST form handling
- Regex email validation with preg_match()
- password_hash() and password_verify()
- htmlspecialchars() for output escaping
- require_once for reusable PHP modules

LIMITATIONS
The sample account is stored in a PHP session, not a database. It is temporary
and may disappear when the session expires or is cleared. This is not a
permanent multi-user registration system. Remember Me and Forgot Password
are visual placeholders only. Bootstrap and image assets use external URLs.
