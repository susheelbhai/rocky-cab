@once
<style>
[x-cloak]{display:none!important}
.blade-clock-face{position:relative;width:210px;height:210px;margin:0 auto}
.blade-clock-hour,.blade-clock-minute{position:absolute;display:flex;align-items:center;justify-content:center;border-radius:50%}
</style>
<script>
    document.addEventListener('alpine:init', () => {
        if (window.__bladeDatetimePickersAlpine) {
            return;
        }
        window.__bladeDatetimePickersAlpine = true;

        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        const years = Array.from({ length: 201 }, (_, i) => 1900 + i);

        const calendar = {
            viewMonth: new Date().getMonth(),
            viewYear: new Date().getFullYear(),
            days: [],
            months,
            years,
            pad(n) {
                return String(n).padStart(2, '0');
            },
            formatDate(date) {
                return date.getFullYear() + '-' + this.pad(date.getMonth() + 1) + '-' + this.pad(date.getDate());
            },
            parseDate(str) {
                if (!str || String(str).length !== 10) {
                    return null;
                }
                const parts = String(str).split('-').map(Number);
                const year = parts[0];
                const month = parts[1];
                const day = parts[2];
                if (!year || !month || !day) {
                    return null;
                }
                const date = new Date(year, month - 1, day);
                if (date.getFullYear() !== year || date.getMonth() !== month - 1 || date.getDate() !== day) {
                    return null;
                }
                return date;
            },
            todayStr() {
                return this.formatDate(new Date());
            },
            isToday(cell) {
                return this.todayStr() === cell.dateStr;
            },
            isInRange(cell) {
                return false;
            },
            syncViewFromDate(str) {
                const parsed = this.parseDate(str);
                const base = parsed || new Date();
                this.viewYear = base.getFullYear();
                this.viewMonth = base.getMonth();
            },
            generateDays() {
                const first = new Date(this.viewYear, this.viewMonth, 1);
                const start = new Date(this.viewYear, this.viewMonth, 1 - first.getDay());
                const days = [];
                for (let i = 0; i < 42; i++) {
                    const date = new Date(start);
                    date.setDate(start.getDate() + i);
                    days.push({
                        day: date.getDate(),
                        dateStr: this.formatDate(date),
                        inMonth: date.getMonth() === this.viewMonth,
                    });
                }
                this.days = days;
            },
            prevMonth() {
                if (this.viewMonth === 0) {
                    this.viewMonth = 11;
                    this.viewYear -= 1;
                } else {
                    this.viewMonth -= 1;
                }
                this.generateDays();
            },
            nextMonth() {
                if (this.viewMonth === 11) {
                    this.viewMonth = 0;
                    this.viewYear += 1;
                } else {
                    this.viewMonth += 1;
                }
                this.generateDays();
            },
            dayClass(cell) {
                const selected = this.isSelected(cell);
                const inRange = this.isInRange(cell);
                const today = this.isToday(cell);
                if (selected) {
                    return 'bg-primary text-primary-foreground';
                }
                if (inRange) {
                    return 'bg-accent/50 text-foreground';
                }
                if (today) {
                    return 'bg-accent text-accent-foreground';
                }
                if (!cell.inMonth) {
                    return 'text-muted-foreground';
                }
                return 'text-foreground hover:bg-accent';
            },
            applyDateInput(event, current) {
                let next = event.target.value.replace(/[^\d-]/g, '');
                const isDeleting = next.length < (this.lastValue || '').length;

                if (!isDeleting) {
                    if (next.length >= 4 && next[4] !== '-') {
                        next = next.slice(0, 4) + '-' + next.slice(4);
                    }
                    if (next.length >= 7 && next[7] !== '-') {
                        next = next.slice(0, 7) + '-' + next.slice(7);
                    }
                }

                next = next.slice(0, 10);

                if (next.length >= 6) {
                    const month = parseInt(next.substring(5, 7), 10);
                    if (month > 12 || (next.length === 6 && next[5] > '1')) {
                        event.target.value = current;
                        return current;
                    }
                }

                if (next.length >= 9) {
                    const month = parseInt(next.substring(5, 7), 10);
                    const day = parseInt(next.substring(8, 10), 10);
                    if (month >= 1 && month <= 12) {
                        const year = parseInt(next.substring(0, 4), 10) || 2000;
                        const daysInMonth = new Date(year, month, 0).getDate();
                        if (day > daysInMonth) {
                            event.target.value = current;
                            return current;
                        }
                        if (next.length === 9) {
                            const firstDayDigit = parseInt(next[8], 10);
                            if (firstDayDigit > 3 || (firstDayDigit === 3 && daysInMonth < 30)) {
                                event.target.value = current;
                                return current;
                            }
                        }
                    }
                }

                if (next.length === 10 && !this.parseDate(next)) {
                    event.target.value = current;
                    return current;
                }

                this.lastValue = next;
                return next;
            },
            onDateKeydown(event) {
                if ([8, 9, 27, 13, 46, 37, 39].includes(event.keyCode)) {
                    return;
                }
                if ((event.ctrlKey || event.metaKey) && [65, 67, 86, 88].includes(event.keyCode)) {
                    return;
                }
                if (!/[\d-]/.test(event.key)) {
                    event.preventDefault();
                }
            },
        };

        const timeFns = {
            parseTime(str) {
                if (!str) {
                    return null;
                }
                const parts = String(str).split(':');
                if (parts.length < 2) {
                    return null;
                }
                const hour = parseInt(parts[0], 10);
                const minute = parseInt(parts[1], 10);
                if (isNaN(hour) || isNaN(minute) || hour < 0 || hour > 23 || minute < 0 || minute > 59) {
                    return null;
                }
                return { hour, minute };
            },
            formatTime24(hour, minute) {
                return this.pad(hour) + ':' + this.pad(minute);
            },
            hour12From24(hour) {
                return hour % 12 || 12;
            },
            periodFrom24(hour) {
                return hour >= 12 ? 'PM' : 'AM';
            },
            toHour24(hour12, period) {
                if (period === 'PM' && hour12 !== 12) {
                    return hour12 + 12;
                }
                if (period === 'AM' && hour12 === 12) {
                    return 0;
                }
                return hour12;
            },
            displayTime(value, timeFormat) {
                const parsed = this.parseTime(value);
                if (!parsed) {
                    return '';
                }
                if (timeFormat === '12') {
                    return this.pad(this.hour12From24(parsed.hour)) + ':' + this.pad(parsed.minute) + ' ' + this.periodFrom24(parsed.hour);
                }
                return this.formatTime24(parsed.hour, parsed.minute);
            },
        };

        Alpine.data('inputDatePicker', (initialValue = '') => ({
            ...calendar,
            days: [],
            viewMonth: new Date().getMonth(),
            viewYear: new Date().getFullYear(),
            value: initialValue || '',
            lastValue: initialValue || '',
            open: false,
            init() {
                this.syncViewFromDate(this.value);
                this.generateDays();
            },
            isSelected(cell) {
                return this.value === cell.dateStr;
            },
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.syncViewFromDate(this.value);
                    this.generateDays();
                }
            },
            selectDate(cell) {
                this.value = cell.dateStr;
                this.lastValue = cell.dateStr;
                this.open = false;
            },
            onInput(event) {
                this.value = this.applyDateInput(event, this.value);
            },
        }));

        Alpine.data('inputDateRangePicker', (config = {}) => ({
            ...calendar,
            days: [],
            viewMonth: new Date().getMonth(),
            viewYear: new Date().getFullYear(),
            from: config.from || '',
            to: config.to || '',
            open: false,
            placeholder: config.placeholder || 'Select date range',
            init() {
                this.syncViewFromDate(this.from);
                this.generateDays();
            },
            isSelected(cell) {
                return cell.dateStr === this.from || cell.dateStr === this.to;
            },
            isInRange(cell) {
                if (!this.from || !this.to) {
                    return false;
                }
                return cell.dateStr > this.from && cell.dateStr < this.to;
            },
            displayValue() {
                if (this.from && this.to) {
                    return this.from + ' to ' + this.to;
                }
                if (this.from) {
                    return this.from;
                }
                return this.placeholder;
            },
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.syncViewFromDate(this.from);
                    this.generateDays();
                }
            },
            selectDate(cell) {
                const dateStr = cell.dateStr;
                if (!this.from || (this.from && this.to)) {
                    this.from = dateStr;
                    this.to = '';
                } else if (dateStr < this.from) {
                    this.to = this.from;
                    this.from = dateStr;
                } else {
                    this.to = dateStr;
                }
                if (this.from && this.to && this.from !== this.to) {
                    this.open = false;
                }
            },
        }));

        Alpine.data('inputDateRangeExpended', (config = {}) => ({
            ...calendar,
            days: [],
            viewMonth: new Date().getMonth(),
            viewYear: new Date().getFullYear(),
            from: config.from || '',
            to: config.to || '',
            init() {
                this.syncViewFromDate(this.from);
                this.generateDays();
            },
            isSelected(cell) {
                return cell.dateStr === this.from || cell.dateStr === this.to;
            },
            isInRange(cell) {
                if (!this.from || !this.to) {
                    return false;
                }
                return cell.dateStr > this.from && cell.dateStr < this.to;
            },
            selectDate(cell) {
                const dateStr = cell.dateStr;
                if (!this.from || (this.from && this.to)) {
                    this.from = dateStr;
                    this.to = '';
                } else if (dateStr < this.from) {
                    this.to = this.from;
                    this.from = dateStr;
                } else {
                    this.to = dateStr;
                }
            },
        }));

        Alpine.data('inputTimePicker', (config = {}) => ({
            ...calendar,
            ...timeFns,
            value: config.value || '',
            lastValue: config.value || '',
            timeFormat: config.timeFormat || '12',
            placeholder: config.placeholder || 'Select time',
            open: false,
            hourOpen: false,
            minuteOpen: false,
            periodOpen: false,
            get hourOptions() {
                if (this.timeFormat === '12') {
                    return Array.from({ length: 12 }, (_, i) => i + 1);
                }
                return Array.from({ length: 24 }, (_, i) => i);
            },
            minuteOptions: Array.from({ length: 60 }, (_, i) => i),
            parsed() {
                return this.parseTime(this.value) || { hour: this.timeFormat === '12' ? 12 : 0, minute: 0 };
            },
            currentHour() {
                const hour = this.parsed().hour;
                return this.timeFormat === '12' ? this.hour12From24(hour) : hour;
            },
            currentMinute() {
                return this.parsed().minute;
            },
            currentPeriod() {
                return this.periodFrom24(this.parsed().hour);
            },
            shownTime() {
                return this.value ? this.displayTime(this.value, this.timeFormat) : this.placeholder;
            },
            commit(hour24, minute) {
                this.value = this.formatTime24(hour24, minute);
                this.lastValue = this.value;
            },
            setHour(hour) {
                const minute = this.currentMinute();
                const hour24 = this.timeFormat === '12' ? this.toHour24(hour, this.currentPeriod()) : hour;
                this.commit(hour24, minute);
                this.hourOpen = false;
            },
            setMinute(minute) {
                const parsed = this.parsed();
                this.commit(parsed.hour, minute);
                this.minuteOpen = false;
            },
            setPeriod(period) {
                const hour24 = this.toHour24(this.currentHour(), period);
                this.commit(hour24, this.currentMinute());
                this.periodOpen = false;
            },
            onTimeInput(event) {
                let next = event.target.value.replace(/[^\d:]/g, '');
                const isDeleting = next.length < (this.lastValue || '').length;
                if (!isDeleting && next.length >= 2 && next[2] !== ':') {
                    next = next.slice(0, 2) + ':' + next.slice(2);
                }
                next = next.slice(0, 5);
                if (next.length >= 2) {
                    const hour = parseInt(next.substring(0, 2), 10);
                    if (hour > 23) {
                        event.target.value = this.value;
                        return;
                    }
                }
                if (next.length >= 4) {
                    const minute = parseInt(next.substring(3, 5), 10);
                    if (minute > 59 || (next.length === 4 && parseInt(next[3], 10) > 5)) {
                        event.target.value = this.value;
                        return;
                    }
                }
                this.value = next;
                this.lastValue = next;
            },
        }));

        Alpine.data('inputClockTimePicker', (initialValue = '') => ({
            ...calendar,
            ...timeFns,
            value: initialValue || '',
            open: false,
            hour: null,
            minute: null,
            ampm: 'AM',
            minuteMarks: Array.from({ length: 60 }, (_, i) => i),
            init() {
                this.hydrateFromValue();
            },
            hydrateFromValue() {
                const parsed = this.parseTime(this.value);
                if (!parsed) {
                    return;
                }
                this.ampm = this.periodFrom24(parsed.hour);
                this.hour = this.hour12From24(parsed.hour);
                this.minute = parsed.minute;
            },
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    const parsed = this.parseTime(this.value);
                    if (parsed) {
                        this.ampm = this.periodFrom24(parsed.hour);
                        this.minute = parsed.minute;
                    }
                    this.hour = null;
                }
            },
            getPosition(index, total, radius) {
                const angle = (index / total) * 2 * Math.PI - Math.PI / 2;
                return {
                    left: (50 + radius * Math.cos(angle)) + '%',
                    top: (50 + radius * Math.sin(angle)) + '%',
                    angle,
                };
            },
            hourStyle(h) {
                const index = h === 12 ? 0 : h;
                const pos = this.getPosition(index, 12, 40);
                return {
                    position: 'absolute',
                    left: pos.left,
                    top: pos.top,
                    transform: 'translate(-50%, -50%)',
                };
            },
            minuteStyle(m) {
                const pos = this.getPosition(m, 60, 40);
                const style = {
                    position: 'absolute',
                    left: pos.left,
                    top: pos.top,
                    transform: 'translate(-50%, -50%)',
                };
                if (this.minute === m) {
                    style.background = 'var(--primary)';
                    style.color = 'var(--primary-foreground)';
                    style.opacity = '1';
                }
                return style;
            },
            handPoint(index, total, length) {
                const { angle } = this.getPosition(index, total, 40);
                const center = 105;
                return {
                    x2: center + length * Math.cos(angle),
                    y2: center + length * Math.sin(angle),
                };
            },
            hourHandIndex() {
                if (this.hour !== null) {
                    return this.hour === 12 ? 0 : this.hour;
                }
                if (!this.value) {
                    return null;
                }
                const h = parseInt(this.value.split(':')[0], 10);
                return h === 0 || h === 12 ? 0 : h % 12;
            },
            hourHand() {
                const index = this.hourHandIndex();
                if (index === null) {
                    return { x2: 105, y2: 105, show: false };
                }
                return { ...this.handPoint(index, 12, 32), show: true };
            },
            minuteHand() {
                let minute = this.minute;
                if (minute === null && this.value) {
                    const parsed = this.parseTime(this.value);
                    minute = parsed ? parsed.minute : null;
                }
                if (minute === null) {
                    return { x2: 105, y2: 105, show: false };
                }
                return { ...this.handPoint(minute, 60, 50), show: true };
            },
            selectHourMode() {
                this.hour = null;
            },
            selectMinuteMode() {
                if (this.hour !== null) {
                    return;
                }
                const parsed = this.parseTime(this.value);
                if (!parsed) {
                    return;
                }
                this.hour = this.hour12From24(parsed.hour);
                if (this.minute === null) {
                    this.minute = parsed.minute;
                }
            },
            selectClockHour(h) {
                this.hour = h;
            },
            selectClockMinute(m) {
                this.minute = m;
                this.commitClock(false);
            },
            commitClock(close) {
                if (this.hour === null || this.minute === null) {
                    return;
                }
                this.value = this.formatTime24(this.toHour24(this.hour, this.ampm), this.minute);
                if (close) {
                    this.open = false;
                }
            },
        }));

        Alpine.data('inputDateTimePicker', (config = {}) => ({
            ...calendar,
            ...timeFns,
            days: [],
            viewMonth: new Date().getMonth(),
            viewYear: new Date().getFullYear(),
            date: config.date || '',
            lastValue: config.date || '',
            time: config.time || '',
            timeFormat: config.timeFormat || '12',
            dateOpen: false,
            timeOpen: false,
            hourOpen: false,
            minuteOpen: false,
            periodOpen: false,
            placeholder: config.placeholder || 'Select time',
            init() {
                this.syncViewFromDate(this.date);
                this.generateDays();
            },
            combined() {
                if (!this.date && !this.time) {
                    return '';
                }
                if (!this.date) {
                    return '';
                }
                if (!this.time) {
                    return this.date;
                }
                return this.date + 'T' + this.time;
            },
            isSelected(cell) {
                return this.date === cell.dateStr;
            },
            toggleDate() {
                this.dateOpen = !this.dateOpen;
                this.timeOpen = false;
                if (this.dateOpen) {
                    this.syncViewFromDate(this.date);
                    this.generateDays();
                }
            },
            selectDate(cell) {
                this.date = cell.dateStr;
                this.lastValue = cell.dateStr;
                this.dateOpen = false;
            },
            onInput(event) {
                this.date = this.applyDateInput(event, this.date);
            },
            get hourOptions() {
                if (this.timeFormat === '12') {
                    return Array.from({ length: 12 }, (_, i) => i + 1);
                }
                return Array.from({ length: 24 }, (_, i) => i);
            },
            minuteOptions: Array.from({ length: 60 }, (_, i) => i),
            parsed() {
                return this.parseTime(this.time) || { hour: this.timeFormat === '12' ? 12 : 0, minute: 0 };
            },
            currentHour() {
                const hour = this.parsed().hour;
                return this.timeFormat === '12' ? this.hour12From24(hour) : hour;
            },
            currentMinute() {
                return this.parsed().minute;
            },
            currentPeriod() {
                return this.periodFrom24(this.parsed().hour);
            },
            shownTime() {
                return this.time ? this.displayTime(this.time, this.timeFormat) : this.placeholder;
            },
            commit(hour24, minute) {
                this.time = this.formatTime24(hour24, minute);
            },
            setHour(hour) {
                const hour24 = this.timeFormat === '12' ? this.toHour24(hour, this.currentPeriod()) : hour;
                this.commit(hour24, this.currentMinute());
                this.hourOpen = false;
            },
            setMinute(minute) {
                this.commit(this.parsed().hour, minute);
                this.minuteOpen = false;
            },
            setPeriod(period) {
                this.commit(this.toHour24(this.currentHour(), period), this.currentMinute());
                this.periodOpen = false;
            },
        }));

        Alpine.data('nativeDateInput', () => ({
            pickerOpen: false,
            onMouseDown(event) {
                const input = this.$refs.nativeInput;
                if (!input || typeof input.showPicker !== 'function') {
                    return;
                }
                const isActive = document.activeElement === input;
                if (isActive && this.pickerOpen) {
                    event.preventDefault();
                    this.pickerOpen = false;
                    input.blur();
                    return;
                }
                const rect = input.getBoundingClientRect();
                const clickX = event.clientX - rect.left;
                if (clickX > rect.width - 40) {
                    event.preventDefault();
                    input.showPicker();
                    this.pickerOpen = true;
                    input.focus();
                }
            },
            onChange() {
                this.pickerOpen = false;
            },
            onBlur() {
                this.pickerOpen = false;
            },
        }));
    });
</script>
@endonce
