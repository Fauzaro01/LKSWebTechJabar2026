import { fieldValue } from '../lib/fields.js';
import ImageSlot from './ImageSlot.jsx';

function PhotoIcon() {
  return (
    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="1" y="1" width="30" height="30" stroke="currentColor" strokeWidth="1.5" />
      <circle cx="10" cy="11" r="3" stroke="currentColor" strokeWidth="1.5" />
      <path d="M1 22l8-7 6 5 5-4 11 9" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
    </svg>
  );
}

export default function DayPlanPreview({ block, dayNumber }) {
  const title = fieldValue(block, 'day_title');
  const description = fieldValue(block, 'day_description');
  const photo = fieldValue(block, 'day_photo');

  return (
    <div className="preview-about">
      <ImageSlot
        value={photo}
        label="day_photo"
        icon={<PhotoIcon />}
        placeholderClassName="preview-about__image-placeholder"
        imageClassName="preview-about__image-placeholder"
      />
      <div className="preview-about__body">
        <div className="preview-about__label">Day {dayNumber}</div>
        <h2 className="preview-about__heading">{title || 'Untitled Day'}</h2>
        {description && <p className="preview-about__description">{description}</p>}
      </div>
    </div>
  );
}
