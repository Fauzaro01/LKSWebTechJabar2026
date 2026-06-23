import { useState } from 'react';

export default function ImageSlot({ value, label, placeholderClassName, imageClassName, icon, alt, bare = false }) {
  const [failed, setFailed] = useState(false);

  if (value && !failed) {
    return (
      <img
        src={value}
        alt={alt || label}
        className={imageClassName}
        style={{ width: '100%', height: '100%', objectFit: 'cover', display: 'block' }}
        onError={() => setFailed(true)}
      />
    );
  }

  if (bare) {
    return icon;
  }

  return (
    <div className={placeholderClassName}>
      {icon}
      <span>{failed ? `${label} (failed to load)` : label}</span>
    </div>
  );
}
