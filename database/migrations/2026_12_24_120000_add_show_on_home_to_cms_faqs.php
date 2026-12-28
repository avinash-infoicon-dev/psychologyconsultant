<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cms_faqs')) {
            return;
        }

        if (! Schema::hasColumn('cms_faqs', 'show_on_home')) {
            Schema::table('cms_faqs', function (Blueprint $table) {
                $table->boolean('show_on_home')->default(false)->after('is_active');
            });
        }

        $this->seedTeaserFaqs();
    }

    public function down(): void
    {
        if (Schema::hasTable('cms_faqs') && Schema::hasColumn('cms_faqs', 'show_on_home')) {
            Schema::table('cms_faqs', function (Blueprint $table) {
                $table->dropColumn('show_on_home');
            });
        }
    }

    private function seedTeaserFaqs(): void
    {
        if (! Schema::hasTable('cms_faq_translations')) {
            return;
        }

        $now = now();

        foreach ($this->teaserFaqs() as $row) {
            $existingId = DB::table('cms_faq_translations')
                ->where('locale', 'fr_CH')
                ->where('question', $row['translations']['fr_CH']['question'])
                ->value('cms_faq_id');

            if ($existingId) {
                DB::table('cms_faqs')->where('id', $existingId)->update([
                    'is_active' => true,
                    'show_on_home' => true,
                    'sort_order' => $row['sort_order'],
                    'updated_at' => $now,
                ]);

                continue;
            }

            $id = DB::table('cms_faqs')->insertGetId([
                'is_active' => true,
                'show_on_home' => true,
                'sort_order' => $row['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($row['translations'] as $locale => $translation) {
                DB::table('cms_faq_translations')->insert([
                    'cms_faq_id' => $id,
                    'locale' => $locale,
                    'question' => $translation['question'],
                    'answer' => $translation['answer'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * @return list<array{sort_order: int, translations: array<string, array{question: string, answer: string}>}>
     */
    private function teaserFaqs(): array
    {
        return [
            [
                'sort_order' => 16,
                'translations' => [
                    'fr_CH' => [
                        'question' => 'Qu’est-ce qu’un échange avec mon psychologue ?',
                        'answer' => 'Un échange comprend votre message et la réponse personnalisée de votre psychologue. Présentez votre situation et formulez votre question ou votre besoin dans un message, par écrit, dictée ou audio selon votre formule. Un simple message de prise de contact ne décompte pas d’échange. Si des précisions sont nécessaires, votre psychologue vous les demandera ou vous proposera la suite adaptée.',
                    ],
                    'en' => [
                        'question' => 'What is an exchange with my psychologist?',
                        'answer' => 'An exchange includes your message and your psychologist’s personal reply. Present your situation and ask your question or describe your need in a message, in writing, by dictation, or by audio depending on your plan. A simple introductory message does not count as an exchange. If clarification is needed, your psychologist will ask for it or suggest the right next step.',
                    ],
                ],
            ],
            [
                'sort_order' => 17,
                'translations' => [
                    'fr_CH' => [
                        'question' => 'Quelle est la différence entre la dictée et l’audio ?',
                        'answer' => 'La dictée transforme votre voix en texte : vous parlez à votre téléphone, puis vous envoyez un message écrit. Avec l’audio, vous envoyez directement un enregistrement de votre voix et votre psychologue vous répond également par message vocal. L’audio est inclus dans les formules Standard et Intensif.',
                    ],
                    'en' => [
                        'question' => 'What is the difference between dictation and audio?',
                        'answer' => 'Dictation turns your voice into text: you speak into your phone, then send a written message. With audio, you send a recording of your voice directly and your psychologist also replies with a voice message. Audio is included in the Standard and Intensive plans.',
                    ],
                ],
            ],
            [
                'sort_order' => 18,
                'translations' => [
                    'fr_CH' => [
                        'question' => 'Comment sont calculés les délais de réponse ?',
                        'answer' => 'Le délai commence à l’envoi de votre demande. Pour les offres À la demande et Essentiel, la réponse intervient sous 48 heures ouvrées ; pour Standard, sous 24 heures ouvrées. Les heures ouvrées sont comptées du lundi au samedi, hors dimanche. Avec Intensif, la réponse est prioritaire, en moins de 24 heures, 7 jours sur 7, dimanche compris.',
                    ],
                    'en' => [
                        'question' => 'How are response times calculated?',
                        'answer' => 'The delay starts when you send your request. For On demand and Essential, the reply arrives within 48 business hours; for Standard, within 24 business hours. Business hours run from Monday to Saturday, excluding Sunday. With Intensive, the reply is a priority, in less than 24 hours, 7 days a week, including Sunday.',
                    ],
                ],
            ],
            [
                'sort_order' => 19,
                'translations' => [
                    'fr_CH' => [
                        'question' => 'Que deviennent mes échanges non utilisés ?',
                        'answer' => 'Vos échanges inclus sont renouvelés à chaque période mensuelle d’abonnement. Les échanges non utilisés ne sont ni reportés sur le mois suivant ni remboursés.',
                    ],
                    'en' => [
                        'question' => 'What happens to my unused exchanges?',
                        'answer' => 'Exchanges included in your plan are renewed with each monthly subscription period. Unused exchanges are neither carried over to the next month nor refunded.',
                    ],
                ],
            ],
            [
                'sort_order' => 20,
                'translations' => [
                    'fr_CH' => [
                        'question' => 'Puis-je modifier ou résilier mon abonnement ?',
                        'answer' => 'Oui. Vous pouvez changer de formule ou résilier votre abonnement à tout moment, selon les modalités prévues dans les conditions générales. La modification ou la résiliation ne donne pas lieu à un remboursement de la période déjà payée, sous réserve des conditions générales et des droits applicables.',
                    ],
                    'en' => [
                        'question' => 'Can I change or cancel my subscription?',
                        'answer' => 'Yes. You can change plan or cancel your subscription at any time, according to the terms set out in the general conditions. Changing or cancelling does not refund the period already paid, subject to the general conditions and applicable rights.',
                    ],
                ],
            ],
            [
                'sort_order' => 21,
                'translations' => [
                    'fr_CH' => [
                        'question' => 'Puis-je conserver le même psychologue au fil de mon suivi ?',
                        'answer' => 'Oui. Vous pouvez poursuivre vos échanges avec le même psychologue afin de construire une relation de confiance dans la durée. Si vous le souhaitez, vous pouvez également changer de psychologue en cours de suivi, selon les disponibilités.',
                    ],
                    'en' => [
                        'question' => 'Can I keep the same psychologist throughout my follow-up?',
                        'answer' => 'Yes. You can continue exchanging with the same psychologist in order to build a trusting relationship over time. If you wish, you can also change psychologist during your follow-up, depending on availability.',
                    ],
                ],
            ],
        ];
    }
};
