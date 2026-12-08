<?php

use App\Models\Exam;
use App\Models\ExamAccessLink;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('a visitor can switch the application language to French', function () {
    $this->from(route('home'))
        ->post(route('locale.store'), ['locale' => 'fr'])
        ->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSessionHas('locale', 'fr')
        ->assertSee('<html lang="fr"', false);
});

test('only supported languages can be selected', function () {
    $this->post(route('locale.store'), ['locale' => 'de'])
        ->assertSessionHasErrors('locale');
});

test('the dashboard is displayed in the selected language', function () {
    $examiner = User::factory()->examiner()->create();

    $this->withSession(['locale' => 'fr'])
        ->actingAs($examiner)
        ->get(backpack_url('dashboard'))
        ->assertOk()
        ->assertSee('Apercu des examens')
        ->assertSee('Tous les examens')
        ->assertSee('name="locale"', false);
});

test('the student exam page is displayed in the selected language', function () {
    $exam = Exam::factory()->create(['title' => 'French exam']);
    $link = ExamAccessLink::factory()->create(['exam_id' => $exam->id]);

    $this->withSession(['locale' => 'fr'])
        ->get(route('exam.take', [$link->public_key, $link->access_token]))
        ->assertOk()
        ->assertSee('Avant de commencer')
        ->assertSee('Informations de l\'etudiant');
});
