<?php

namespace App\Services;

use App\Models\CorporatePage;
use App\Enums\CorporatePageType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CorporatePageService
{
    public function create(array $data): CorporatePage
    {
        return CorporatePage::create([
            'type' => $data['type'],
            'title' => $data['title'],
            'content' => $data['content'],
            'is_active' => $data['is_active'] ?? true,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);
    }

    public function findAll(): Collection
    {
        return CorporatePage::orderBy('created_at', 'desc')->get();
    }

    public function findActive(): Collection
    {
        return CorporatePage::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findOne(string $id): CorporatePage
    {
        $corporatePage = CorporatePage::find($id);

        if (!$corporatePage) {
            throw new ModelNotFoundException('Kurumsal sayfa bulunamadı');
        }

        return $corporatePage;
    }

    public function update(string $id, array $data): CorporatePage
    {
        $corporatePage = $this->findOne($id);

        $corporatePage->update([
            'type' => $data['type'],
            'title' => $data['title'],
            'content' => $data['content'],
            'is_active' => $data['is_active'] ?? true,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'updated_by' => auth()->id(),
        ]);

        return $corporatePage;
    }

    public function remove(string $id): void
    {
        $corporatePage = $this->findOne($id);
        $corporatePage->delete();
    }

    public function findByType(CorporatePageType $type): CorporatePage
    {
        $corporatePage = CorporatePage::where('type', $type->value)
            ->where('is_active', true)
            ->first();

        if (!$corporatePage) {
            throw new ModelNotFoundException('Kurumsal sayfa bulunamadı');
        }

        return $corporatePage;
    }

    /**
     * Varsayılan kurumsal sayfaları oluştur
     */
    public function createDefaultPages(): array
    {
        $defaultPages = [
            CorporatePageType::PRIVACY_POLICY->value => [
                'title' => 'Gizlilik Politikası',
                'content' => '<h2>Gizlilik Politikası</h2><p>Bu gizlilik politikası, web sitemizi ziyaret ettiğinizde toplanan kişisel bilgilerinizin nasıl kullanıldığını açıklar.</p><h3>Toplanan Bilgiler</h3><p>Web sitemizi ziyaret ettiğinizde, IP adresiniz, tarayıcı türünüz ve ziyaret ettiğiniz sayfalar gibi teknik bilgiler otomatik olarak toplanır.</p><h3>Bilgilerin Kullanımı</h3><p>Toplanan bilgiler yalnızca hizmet kalitemizi artırmak ve güvenlik sağlamak amacıyla kullanılır.</p><h3>Kişisel Verilerin Korunması</h3><p>Kişisel verileriniz 6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında işlenir ve korunur.</p>',
                'meta_title' => 'Gizlilik Politikası',
                'meta_description' => 'Web sitemizdeki gizlilik politikamız hakkında detaylı bilgi.'
            ],
            CorporatePageType::TERMS_OF_SERVICE->value => [
                'title' => 'Kullanım Şartları',
                'content' => '<h2>Kullanım Şartları</h2><p>Bu web sitesini kullanarak aşağıdaki şartları kabul etmiş sayılırsınız.</p><h3>Genel Kurallar</h3><p>Web sitemizdeki içerikleri ticari olmayan amaçlarla kullanabilirsiniz. İçeriklerin telif hakları şirketimize aittir.</p><h3>Yasaklanan Davranışlar</h3><p>Web sitesinde zararlı içerik paylaşmak, spam göndermek veya başkalarının haklarını ihlal etmek yasaktır.</p><h3>Sorumluluk Sınırlaması</h3><p>Web sitesinden kaynaklanan herhangi bir zarar için şirketimiz sorumlu değildir.</p>',
                'meta_title' => 'Kullanım Şartları',
                'meta_description' => 'Web sitesi kullanım şartları ve kuralları.'
            ],
            CorporatePageType::COOKIE_POLICY->value => [
                'title' => 'Çerez Politikası',
                'content' => '<h2>Çerez Politikası</h2><p>Web sitemizde çerezler kullanılmaktadır. Bu sayfa çerez kullanımımız hakkında bilgi verir.</p><h3>Çerez Nedir?</h3><p>Çerezler, web sitelerinin ziyaretçilerin bilgisayarlarına yerleştirdiği küçük metin dosyalarıdır.</p><h3>Çerez Türleri</h3><p>Zorunlu çerezler ve performans çerezleri kullanmaktayız. Zorunlu çerezler sitenin çalışması için gereklidir.</p><h3>Çerez Yönetimi</h3><p>Tarayıcı ayarlarınızdan çerezleri yönetebilirsiniz.</p>',
                'meta_title' => 'Çerez Politikası',
                'meta_description' => 'Web sitemizdeki çerez kullanımı hakkında bilgiler.'
            ],
            CorporatePageType::KVKK->value => [
                'title' => 'KVKK Aydınlatma Metni',
                'content' => '<h2>KVKK Aydınlatma Metni</h2><p>6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında kişisel verilerinizin işlenmesi hakkında bilgilendirme.</p><h3>Veri Sorumlusu</h3><p>Kişisel verilerinizin işlenmesinden sorumlu taraf şirketimizdir.</p><h3>İşleme Amaçları</h3><p>Kişisel verileriniz hizmet sunumu, iletişim ve yasal yükümlülüklerin yerine getirilmesi amacıyla işlenir.</p><h3>Haklarınız</h3><p>KVKK kapsamında bilgi talep etme, düzeltme, silme ve işleme itiraz etme haklarınız bulunmaktadır.</p>',
                'meta_title' => 'KVKK Aydınlatma Metni',
                'meta_description' => 'Kişisel verilerin korunması kanunu kapsamında aydınlatma metni.'
            ]
        ];

        $createdPages = [];

        foreach ($defaultPages as $type => $pageData) {
            // Sayfa zaten varsa atla
            $existingPage = CorporatePage::where('type', $type)->first();
            if ($existingPage) {
                continue;
            }

            $page = CorporatePage::create([
                'type' => $type,
                'title' => $pageData['title'],
                'content' => $pageData['content'],
                'is_active' => true,
                'meta_title' => $pageData['meta_title'],
                'meta_description' => $pageData['meta_description'],
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            $createdPages[] = $page;
        }

        return $createdPages;
    }
}
