import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext.jsx';

export default function Navbar() {
  const { user, logout } = useAuth();

  async function handleLogout() {
    try {
      await logout();
    } catch {
      // Even if the API call fails (e.g. offline), the local session
      // has already been cleared by AuthContext's logout().
    }
  }

  return (
    <nav className="navbar">
      <Link to="/itineraries" className="navbar__brand">
        TripPlanner
      </Link>
      <div className="navbar__actions">
        <button className="navbar__menu-toggle" type="button" aria-label="Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
        <button className="btn btn--ghost btn--sm" type="button">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="6.5" cy="4.5" r="2.5" stroke="currentColor" strokeWidth="1.5" />
            <path
              d="M1 12c0-2.485 2.462-4.5 5.5-4.5S12 9.515 12 12"
              stroke="currentColor"
              strokeWidth="1.5"
              strokeLinecap="square"
            />
          </svg>
          {user?.name || 'Account'}
        </button>
        <button className="btn btn--ghost btn--sm" type="button" onClick={handleLogout}>
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
              d="M5 1h3v1.5L9.5 4h2V11H1.5V4h2L5 2.5V1z"
              stroke="currentColor"
              strokeWidth="1.5"
              strokeLinejoin="round"
            />
            <path d="M9 7.5L7 9.5l-2-2" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" strokeLinejoin="round" />
          </svg>
          Logout
        </button>
      </div>
    </nav>
  );
}
