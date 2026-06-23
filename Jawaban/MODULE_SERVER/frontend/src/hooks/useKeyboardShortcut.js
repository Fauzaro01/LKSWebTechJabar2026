import { useEffect } from 'react';

/**
 * Registers a global keyboard shortcut while the owning component is
 * mounted. `combo` is matched against `key` (case-insensitive) plus
 * the `alt` modifier, e.g. { key: 'n', alt: true } for Alt+N.
 *
 * Ignores keystrokes while the user is typing in a text input,
 * textarea, or select, except for the Escape key (which should
 * always be able to close the currently open form/panel).
 */
export function useKeyboardShortcut(combo, handler, { enabled = true } = {}) {
  useEffect(() => {
    if (!enabled) return undefined;

    function onKeyDown(event) {
      const isEscape = event.key === 'Escape';
      const target = event.target;
      const isTyping =
        target instanceof HTMLElement &&
        ['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName);

      if (isTyping && !isEscape) return;

      const keyMatches = event.key.toLowerCase() === combo.key.toLowerCase();
      const altMatches = Boolean(combo.alt) === event.altKey;

      if (keyMatches && altMatches) {
        event.preventDefault();
        handler(event);
      }
    }

    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [combo.key, combo.alt, handler, enabled]);
}
