// Format the JD Learn quiz timer without changing its authoritative clock or DOM hook.
document.addEventListener('DOMContentLoaded', () => {
  const source = document.querySelector('#jlms-quiz #jlms-quiz-timer');
  const display = document.getElementById('op-quiz-timer-display');
  if (!source || !display || typeof MutationObserver !== 'function') return;
  const countdown = display.querySelector('.op-quiz-countdown');
  const deadline = display.querySelector('time');
  if (!countdown || !deadline) return;
  const locale = document.documentElement.lang || 'it-IT';
  let dateFormat, timeFormat;
  try {
    const timeZone = display.dataset.timezone || 'UTC';
    dateFormat = new Intl.DateTimeFormat(locale, {day:'numeric', month:'short', year:'numeric', timeZone});
    timeFormat = new Intl.DateTimeFormat(locale, {hour:'2-digit', minute:'2-digit', hourCycle:'h23', timeZone});
  } catch {
    return; // Keep the readable, wrapping original if locale or timezone is unsupported.
  }
  const render = () => {
    const match = source.textContent.trim().match(/^(\d+:\d{2})\s*·.*?(\d{4}-\d{2}-\d{2}) (\d{2}:\d{2}:\d{2}) UTC$/u);
    const date = match ? new Date(match[2] + 'T' + match[3] + 'Z') : null;
    if (!date || !Number.isFinite(date.getTime())) {
      display.hidden = true;
      source.hidden = false;
      return;
    }
    countdown.textContent = match[1];
    const iso = date.toISOString();
    if (deadline.dateTime !== iso) {
      deadline.dateTime = iso;
      deadline.textContent = dateFormat.format(date) + ' ' + timeFormat.format(date);
    }
    source.hidden = true;
    display.hidden = false;
  };
  new MutationObserver(render).observe(source, {childList:true, characterData:true, subtree:true});
  render();
});
