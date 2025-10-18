<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,
            CategorySeeder::class,
            KeyWordSeeder::class,
            TagSeeder::class,
            TechnologiesUsedSeeder::class,
            MainSectionsSeeder::class,
            ArticleCategorySeeder::class,
            ArticleSeeder::class,
            ArticleInteractionSeeder::class,
            FooterListSeeder::class,
            OrderSeeder::class,
            ProposalSeeder::class,
            MemberSeeder::class,
            ProviderProjectSeeder::class,
            QuestionAnswerSeeder::class,
            PrivacyPolicySeeder::class,
            TermsConditionSeeder::class,
            SocialContactInfoSeeder::class,
            MainSectionsSeeder::class,
            ServicesSeeder::class,
            ContactMessagesSeeder::class,
            CurrencySeeder::class,
            ServicePurchaseSeeder::class,
            ServiceReviewSeeder::class,
            WithdrawRequestSeeder::class,
            ServiceReviewReplySeeder::class,
        ]);
    }
}
