<?php
function isValidEmail(string $email): bool {
    return preg_match('/^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/', $email) === 1;
}
