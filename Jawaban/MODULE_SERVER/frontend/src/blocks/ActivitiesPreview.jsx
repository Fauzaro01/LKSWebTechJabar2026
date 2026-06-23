import { fieldValue } from '../lib/fields.js';
import ImageSlot from './ImageSlot.jsx';

function ActivityIcon({ variant }) {
  if (variant === 1) {
    return (
      <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 3h16v16H3z" stroke="currentColor" strokeWidth="1.5" />
        <path d="M7 11h8M11 7v8" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
      </svg>
    );
  }

  return (
    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="11" cy="11" r="9" stroke="currentColor" strokeWidth="1.5" />
      <path d="M11 7v4l3 2.5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
    </svg>
  );
}

function ActivityCard({ name, photo, photoLabel, variant }) {
  return (
    <div className="preview-service-card">
      <div className="preview-service-card__icon">
        <ImageSlot value={photo} label={photoLabel} icon={<ActivityIcon variant={variant} />} bare />
      </div>
      <div className="preview-service-card__name">{name || `Activity ${variant}`}</div>
      <div className="preview-service-card__meta">{photoLabel}</div>
    </div>
  );
}

export default function ActivitiesPreview({ block }) {
  const title = fieldValue(block, 'title');
  const activity1Name = fieldValue(block, 'activity_1_name');
  const activity1Photo = fieldValue(block, 'activity_1_photo');
  const activity2Name = fieldValue(block, 'activity_2_name');
  const activity2Photo = fieldValue(block, 'activity_2_photo');

  return (
    <div className="preview-services">
      <div className="preview-services__heading">{title || 'Planned Activities'}</div>
      <div className="preview-services__grid">
        <ActivityCard name={activity1Name} photo={activity1Photo} photoLabel="activity_1_photo" variant={1} />
        <ActivityCard name={activity2Name} photo={activity2Photo} photoLabel="activity_2_photo" variant={2} />
      </div>
    </div>
  );
}
