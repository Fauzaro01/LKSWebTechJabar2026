import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import FormField from '../components/FormField.jsx';
import { usePageTitle } from '../hooks/usePageTitle.js';
import { useAuth } from '../context/AuthContext.jsx';
import { parseApiError } from '../lib/api.js';

export default function RegisterPage() {
  usePageTitle('Register');

  const { register } = useAuth();
  const navigate = useNavigate();

  const [form, setForm] = useState({ name: '', email: '', password: '' });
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
      await register(form);
      navigate('/itineraries', { replace: true });
    } catch (err) {
      const parsed = parseApiError(err);
      setErrors(parsed.errors);
      if (Object.keys(parsed.errors).length === 0) {
        setFormError(parsed.message);
      }
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="auth-panel auth-panel--right">
      <div className="auth-card">
        <div className="auth-card__header">
          <h1 className="auth-card__title">Create Account</h1>
          <p className="auth-card__subtitle">Start planning your trips today</p>
        </div>

        <form className="auth-card__body" onSubmit={handleSubmit}>
          {formError && <div className="alert-banner">{formError}</div>}

          <FormField
            id="name"
            label="Full Name"
            type="text"
            autoComplete="name"
            placeholder="John Doe"
            value={form.name}
            onChange={handleChange('name')}
            error={errors.name?.[0]}
          />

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
            autoComplete="new-password"
            placeholder="••••••••"
            value={form.password}
            onChange={handleChange('password')}
            error={errors.password?.[0]}
            hint={!errors.password ? 'Minimum 6 characters' : undefined}
          />

          <button className="btn btn--primary btn--full" type="submit" disabled={submitting}>
            {submitting ? <span className="spinner" aria-hidden="true" /> : 'Create Account'}
          </button>
        </form>

        <div className="auth-card__footer">
          <span>Already have an account?</span>
          <Link to="/login">Sign in</Link>
        </div>
      </div>
    </div>
  );
}
