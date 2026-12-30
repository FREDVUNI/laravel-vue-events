<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddPriceAndCategoryToEventsTable extends Migration
{
    /**
     * A catalog of price/category values for the demo events seeded by
     * EventFactory, matched by slug, so existing rows get backfilled too.
     */
    private array $catalog = [
        'kampala-colour-splash-festival' => ['price' => 50000, 'category' => 'Festival'],
        'kampala-food-drink-expo' => ['price' => 30000, 'category' => 'Food & Drink'],
        'kampala-live-nights-afrobeat-edition' => ['price' => 80000, 'category' => 'Music'],
        'uganda-tech-innovation-summit' => ['price' => 100000, 'category' => 'Tech'],
        'kampala-city-charity-marathon' => ['price' => 20000, 'category' => 'Sports'],
        'founders-investors-networking-night' => ['price' => 0, 'category' => 'Networking'],
        'uganda-arts-culture-fair' => ['price' => 10000, 'category' => 'Arts & Culture'],
        'digital-skills-bootcamp-for-youth' => ['price' => 0, 'category' => 'Education'],
        'kampala-community-cleanup-picnic' => ['price' => 0, 'category' => 'Community'],
        'comedy-night-live-kampala-edition' => ['price' => 40000, 'category' => 'Comedy'],
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->unsignedInteger('price')->default(0)->after('location');
            $table->string('category')->nullable()->after('price');
        });

        foreach ($this->catalog as $slug => $attrs) {
            DB::table('events')->where('slug', $slug)->update($attrs);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['price', 'category']);
        });
    }
}
