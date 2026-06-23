import Modal from './Modal.jsx';

export default function ConfirmDialog({
  open,
  title,
  message,
  confirmLabel = 'Ok',
  onConfirm,
  onCancel,
  busy = false,
}) {
  return (
    <Modal
      open={open}
      title={title}
      onClose={onCancel}
      labelledBy="confirm-dialog-title"
      className="confirm-dialog"
      footer={
        <>
          <button className="btn btn--ghost" type="button" onClick={onCancel} disabled={busy}>
            Cancel
          </button>
          <button className="btn btn--danger" type="button" onClick={onConfirm} disabled={busy}>
            {busy ? <span className="spinner" aria-hidden="true" /> : confirmLabel}
          </button>
        </>
      }
    >
      <div className="confirm-dialog__icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M11 4v7" stroke="#c0392b" strokeWidth="2" strokeLinecap="square" />
          <circle cx="11" cy="16" r="1" fill="#c0392b" />
          <path d="M3 19L11 3l8 16H3z" stroke="#c0392b" strokeWidth="2" strokeLinejoin="round" />
        </svg>
      </div>
      <p className="confirm-dialog__text">{message}</p>
    </Modal>
  );
}
