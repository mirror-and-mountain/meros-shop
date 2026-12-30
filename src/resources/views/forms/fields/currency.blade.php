<input
    id="{{ $id }}"
    name="{{ $name }}"
    title="{{ $label }}"
    {!! $attributeString !!}
    class="{!! $classString !!}"
    value="{{ \MM\Meros\Shop\Fields\Currency::formatAmount($defaultValue) ?? $defaultValue }}"
    x-data="{
        lastNumericInput: '',
        /** Allows incomplete amounts while editing, but not letters or misplaced signs. */
        isNumericEdit(value) {
            return /^-?[0-9]*(?:[.,][0-9]*)?$/.test(value);
        },
        /** Rejects invalid insertions before they change the value or caret. */
        restrictInput(event) {
            if (!event.cancelable || typeof event.data !== 'string') return;

            const field = this.$el;
            const next = field.value.slice(0, field.selectionStart) + event.data +
                field.value.slice(field.selectionEnd);
            if (!this.isNumericEdit(next)) event.preventDefault();
        },
        /** Normalises the decimal separator or restores the previous edit after an invalid insertion. */
        acceptInput() {
            const field = this.$el;
            if (this.isNumericEdit(field.value)) {
                this.lastNumericInput = field.value.replace(',', '.');
                if (field.value !== this.lastNumericInput) {
                    const { selectionStart, selectionEnd } = field;
                    field.value = this.lastNumericInput;
                    field.setSelectionRange(selectionStart, selectionEnd);
                }
            } else {
                field.value = this.lastNumericInput;
            }
            this.validateAmount();
        },
        /** Returns the canonical amount if the text and numeric constraints pass. */
        validateAmount() {
            const field = this.$el;
            field.setCustomValidity('');
            if (!field.value || field.validity.patternMismatch) return null;

            const [whole, fraction = ''] = field.value.replace(',', '.').split('.');
            const sign = whole.startsWith('-') ? '-' : '';
            const integer = whole.replace(/^-?0*/, '') || '0';
            const amount = `${sign}${integer}.${fraction.padEnd(2, '0').slice(0, 2)}`;

            // Reuse the browser's numeric constraints without changing the displayed text.
            const number = document.createElement('input');
            number.type = 'number';
            for (const bound of ['min', 'max', 'step']) {
                if (field.hasAttribute(`data-currency-${bound}`)) {
                    number.setAttribute(bound, field.getAttribute(`data-currency-${bound}`));
                }
            }
            number.defaultValue = field.defaultValue;
            number.value = amount;
            field.setCustomValidity(number.value ? number.validationMessage : 'Enter a finite currency amount.');
            return field.validity.valid ? amount : null;
        },
        /** Supplies the canonical value even if the form is submitted before blur. */
        getValue() {
            return this.validateAmount() ?? (this.$el.value || null);
        },
        /** Updates the displayed value after editing without changing invalid input. */
        formatAmount() {
            const amount = this.validateAmount();
            if (amount === null || amount === this.$el.value) return;
            this.$el.value = amount;
            this.$el.dispatchEvent(new Event('input', { bubbles: true }));
        }
    }"
    x-init="acceptInput()"
    x-on:beforeinput="restrictInput($event)"
    x-on:input="acceptInput()"
    x-on:change="acceptInput()"
    x-on:blur="formatAmount()"
/>
