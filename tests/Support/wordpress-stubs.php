<?php

if (!function_exists('wp_unslash')) {
    function wp_unslash(string $value): string {
        return stripslashes($value);
    }
}

if (!function_exists('admin_url')) {
    function admin_url(string $path): string {
        return 'https://meros.test/wp-admin/' . $path;
    }

    if (!function_exists('wp_create_nonce')) {
        function wp_create_nonce(string $action): string {
            return 'test-nonce-' . $action;
        }

        if (!function_exists('remove_action')) {
            function remove_action(string $hook, callable $callback, int $priority = 10): bool {
                foreach (\MM\Meros\Foundations\Testing\WordPressState::$hooks[$hook][$priority] ?? [] as $index => [$registered]) {
                    if ($registered === $callback) {
                        unset(\MM\Meros\Foundations\Testing\WordPressState::$hooks[$hook][$priority][$index]);
                        return true;
                    }
                }

                return false;
            }
        }
    }
}
