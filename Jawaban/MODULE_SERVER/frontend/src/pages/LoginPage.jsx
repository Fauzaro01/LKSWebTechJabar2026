import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import FormField from '../components/FormField.jsx';
import { usePageTitle } from '../hooks/usePageTitle.js';
import { useAuth } from '../context/AuthContext.jsx';
import { parseApiError } from '../lib/api.js';

export default function LoginPage() {
  usePageTitle('Login');

  const { login } = useAuth();
  const navigate = useNavigate();

  const [form, setForm] = useState({ email: '', password: '' });
  const [errors, setErrors] = useState({});
  const [formError, setFormError] = useState(null);
  const [submitting, setSubmitting] = useState(false);

  function handleChange(field) {
    return (event) => {
      setForm((prev) => ({ ...prev, [field]: event.target.value }));
    };
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setSubmitting(true);
    setErrors({});
    setFormError(null);

    try {
      await login(form);
      navigate('/itineraries', { replace: true });
    } catch (err) {
      const parsed = parseApiError(err);

      if (parsed.status === 401) {
        // The API returns a single generic message (not tied to a
        // specific field) for incorrect credentials — surface it
        // next to the password field, matching the reference design.
        setErrors({ password: [parsed.message] });
      } else {
        setErrors(parsed.errors);
        if (Object.keys(parsed.errors).length === 0) {
          setFormError(parsed.message);
        }
      }
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="auth-panel">
      <div className="auth-card">
        <div className="auth-card__header">
          <h1 className="auth-card__title">Sign In</h1>
          <p className="auth-card__subtitle">Enter your credentials to continue</p>
        </div>

        <form
          className="auth-card__body"
          onSubmit={handleSubmit}
        >
          {formError && <div className="alert-banner">{formError}</div>}

          <FormField
            id="email"
            label="Email Address"
            type="email"
            autoComplete="email"
            placeholder="you@example.com"
            value={form.email}
            onChange={handleChange('email')}
            error={errors.email?.[0]}
          />

          <FormField
            id="password"
            label="Password"
            type="password"
            autoComplete="current-password"
            placeholder="••••••••"
            value={form.password}
            onChange={handleChange('password')}
            error={errors.password?.[0]}
          />

          <button className="btn btn--primary btn--full" type="submit" disabled={submitting}>
            {submitting ? <span className="spinner" aria-hidden="true" /> : 'Sign In'}
          </button>
        </form>

        <div className="auth-card__footer">
          <span>Don't have an account?</span>
          <Link to="/register">Create one</Link>
        </div>
      </div>
    </div>
  );
}
