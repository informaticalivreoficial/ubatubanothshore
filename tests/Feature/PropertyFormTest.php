<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\Properties\PropertyForm;
use App\Models\Property;
use App\Models\PropertyMonthlyRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PropertyFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_rates_are_persisted_when_saving_the_property(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $property = Property::factory()->create(['zipcode' => '11680000']);

        Livewire::actingAs($user)
            ->test(PropertyForm::class, ['property' => $property])
            ->set('monthly_rates.1.rental_value_couple', '1200.00')
            ->set('monthly_rates.1.value_aditional', '100.00')
            ->call('save', 'published')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('property_monthly_rates', [
            'property_id' => $property->id,
            'month' => 1,
            'rental_value_couple' => 1200,
            'value_aditional' => 100,
        ]);
    }

    public function test_clearing_a_month_removes_its_monthly_rate(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $property = Property::factory()->create(['zipcode' => '11680000']);

        PropertyMonthlyRate::factory()->create([
            'property_id' => $property->id,
            'month' => 2,
            'rental_value_couple' => 900,
            'value_aditional' => null,
        ]);

        Livewire::actingAs($user)
            ->test(PropertyForm::class, ['property' => $property])
            ->set('monthly_rates.2.rental_value_couple', null)
            ->call('save', 'draft')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('property_monthly_rates', [
            'property_id' => $property->id,
            'month' => 2,
        ]);
    }
}
