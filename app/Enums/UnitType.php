&lt;?php

namespace App\Enums;

enum UnitType: string
{
    case ADET = 'adet';
    case AGIRLIK = 'ağırlık';
    case HACIM = 'hacim';
    case UZUNLUK = 'uzunluk';
    case ALAN = 'alan';
    case PAKET = 'paket';
    case KOLI = 'koli';
    case DUZINE = 'düzine';
    case KUTU = 'kutu';
    case SET = 'set';
    case DIGER = 'diğer';

    public function label(): string
    {
        return match($this) {
            self::ADET =&gt; 'Adet',
            self::AGIRLIK =&gt; 'Ağırlık',
            self::HACIM =&gt; 'Hacim',
            self::UZUNLUK =&gt; 'Uzunluk',
            self::ALAN =&gt; 'Alan',
            self::PAKET =&gt; 'Paket',
            self::KOLI =&gt; 'Koli',
            self::DUZINE =&gt; 'Düzine',
            self::KUTU =&gt; 'Kutu',
            self::SET =&gt; 'Set',
            self::DIGER =&gt; 'Diğer',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::ADET =&gt; 'Sayılabilir ürünler için kullanılır',
            self::AGIRLIK =&gt; 'Kilogram, gram gibi ağırlık birimleri',
            self::HACIM =&gt; 'Litre, mililitre gibi hacim birimleri',
            self::UZUNLUK =&gt; 'Metre, santimetre gibi uzunluk birimleri',
            self::ALAN =&gt; 'Metrekare gibi alan birimleri',
            self::PAKET =&gt; 'Paket halinde satılan ürünler',
            self::KOLI =&gt; 'Koli halinde satılan ürünler',
            self::DUZINE =&gt; 'Düzine (12 adet) halinde satılan ürünler',
            self::KUTU =&gt; 'Kutu halinde satılan ürünler',
            self::SET =&gt; 'Set halinde satılan ürünler',
            self::DIGER =&gt; 'Diğer birim türleri',
        };
    }

    public static function options(): array
    {
        return array_map(fn($case) =&gt; [
            'value' =&gt; $case-&gt;value,
            'label' =&gt; $case-&gt;label(),
            'description' =&gt; $case-&gt;description(),
        ], self::cases());
    }
}
