function ErrorIcon() {
  return (
    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="6.5" cy="6.5" r="5.5" stroke="#c0392b" strokeWidth="1.5" />
      <path d="M6.5 4v3" stroke="#c0392b" strokeWidth="1.5" strokeLinecap="square" />
      <circle cx="6.5" cy="9" r="0.7" fill="#c0392b" />
    </svg>
  );
}

export default function FormField({
  id,
  label,
  type = 'text',
  value,
  onChange,
  placeholder,
  error,
  hint,
  optional = false,
  as = 'input',
  autoComplete,
  ...rest
}) {
  const Element = as;

  return (
    <div className="form-group">
      <label className="form-label" htmlFor={id}>
        {label} {optional && <span className="form-hint">(optional)</span>}
      </label>
      <Element
        className={`form-input${error ? ' form-input--error' : ''}`}
        id={id}
        name={id}
        type={as === 'input' ? type : undefined}
        value={value}
        onChange={onChange}
        placeholder={placeholder}
        autoComplete={autoComplete}
        {...rest}
      />
      {error ? (
        <span className="form-error">
          <ErrorIcon />
          {error}
        </span>
      ) : (
        hint && <span className="form-hint">{hint}</span>
      )}
    </div>
  );
}
