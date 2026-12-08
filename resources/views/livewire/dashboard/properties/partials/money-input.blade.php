<div
    x-data="{
        display: '',
        init() {
            let v = '{{ $value ?? '' }}';
            if (v !== '') this.display = this.toDisplay(parseFloat(v));
        },
        toDisplay(num) {
            if (isNaN(num)) return '';
            return num.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        onInput(e) {
            let raw = e.target.value.replace(/\D/g, '');
            if (!raw) { this.display = ''; this.$wire.set('{{ $model }}', null); return; }
            let num = parseInt(raw, 10) / 100;
            this.display = this.toDisplay(num);
            this.$wire.set('{{ $model }}', num.toFixed(2));
        }
    }"
>
    <input
        type="text"
        class="form-control form-control-sm"
        :value="display"
        @input="onInput($event)"
        placeholder="{{ $placeholder ?? '0,00' }}"
        inputmode="numeric"
    />
</div>
