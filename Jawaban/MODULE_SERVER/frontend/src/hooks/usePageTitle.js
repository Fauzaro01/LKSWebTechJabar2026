import { useEffect } from 'react';

/**
 * Sets `document.title` to reflect the current page, e.g. "Login",
 * "Register", "Itineraries", "Itinerary Builder" — per the Phase 2
 * spec's General requirement.
 */
export function usePageTitle(title) {
  useEffect(() => {
    const previous = document.title;
    document.title = title ? `${title} — TripPlanner` : 'TripPlanner';

    return () => {
      document.title = previous;
    };
  }, [title]);
}
