<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('webconfigs')->insert(['key' => 'promptforge.payment_channel.name', 'value' => 'stripe']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.payment_channel.instance', 'value' => 'App\Actions\Payments\Stripe']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.payment_channel.public_key']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.payment_channel.secret_key']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.membership.quota_word_limit', 'value' => 'false']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.membership.quota_word_limit_visibility', 'value' => 'false']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.membership.quota_token_limit', 'value' => 'true']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.membership.quota_token_limit_visibility', 'value' => 'true']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.number_and_currency.currency_code', 'value' => 'USD']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.number_and_currency.currency_symbol', 'value' => '$']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.number_and_currency.decimal_separator', 'value' => '.']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.number_and_currency.thousands_separator', 'value' => ',']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.main_color', 'value' => 'slate']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.accent_color', 'value' => 'cyan']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.desktop_logo_light', 'value' => '/images/desktop_light.svg']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.desktop_logo_dark', 'value' => '/images/desktop_dark.svg']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.mobile_logo_light', 'value' => '/images/mobile_light.svg']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.mobile_logo_dark', 'value' => '/images/mobile_dark.svg']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.app.auth_background_image', 'value' => '/images/auth_background.jpg']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.openai.text_model', 'value' => 'gpt-3.5-turbo']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.openai.chat_model', 'value' => 'gpt-3.5-turbo']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.openai.image_model', 'value' => 'dall-e']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.openai.image_token_256x256', 'value' => '7000']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.openai.image_token_512x512', 'value' => '12000']);
        DB::table('webconfigs')->insert(['key' => 'promptforge.openai.image_token_1024x1024', 'value' => '17000']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('webconfigs')->delete(['key' => 'promptforge.payment_channel.name']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.payment_channel.instance']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.payment_channel.public_key']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.payment_channel.secret_key']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.membership.quota_word_limit']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.membership.quota_word_limit_visibility']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.membership.quota_token_limit']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.membership.quota_token_limit_visibility']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.number_and_currency.currency_code']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.number_and_currency.currency_symbol']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.number_and_currency.decimal_separator']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.number_and_currency.thousands_separator']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.main_color']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.accent_color']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.desktop_logo_light']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.desktop_logo_dark']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.mobile_logo_light']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.mobile_logo_dark']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.app.auth_background_image']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.openai.text_model']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.openai.chat_model']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.openai.image_model']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.openai.image_token_256x256']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.openai.image_token_512x512']);
        DB::table('webconfigs')->delete(['key' => 'promptforge.openai.image_token_1024x1024']);
    }
};
