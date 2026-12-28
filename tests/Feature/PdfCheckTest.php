<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PdfCheckTest extends TestCase
{
    use RefreshDatabase;

    // 1. The 8 PDFs: right number of people, right pages
    public function test_the_8_pdfs_get_the_right_answer()
    {
        $this->travelTo('2026-12-28');   // the rules use today's date, so we fix it

        $files = json_decode(file_get_contents(base_path('tests/data/pdf-check/expected.json')), true);

        foreach ($files as $expected) {
            $pdf = file_get_contents(base_path('tests/data/pdf-check/'.$expected['file']));
            $result = $this->upload($pdf)->inertiaProps('result');

            $this->assertSame($expected['people'], $result['people'], $expected['file']);

            // the pages with people, then the pages we could not read (scans)
            $pages = [...array_keys($result['pages']), ...$result['unreadable']];
            $this->assertSame($expected['pages'], $pages, $expected['file']);
        }
    }

    // 2. The page never receives the data of the passengers
    public function test_the_page_has_no_personal_data()
    {
        $pdf = file_get_contents(base_path('tests/data/pdf-check/list-table.pdf'));

        $this->upload($pdf)
            ->assertSee('people')            // the result is there...
            ->assertDontSee('Sornedal')      // ...but no name
            ->assertDontSee('VZR483726')     // no passport
            ->assertDontSee('17 Sep 1964');  // no birth date
    }

    // 3. A broken PDF gives an error, never "no list"
    public function test_a_broken_pdf_gives_an_error()
    {
        $this->upload('%PDF-1.4 broken')->assertSessionHasErrors('pdf');
    }

    // log in, and send a PDF to the page
    private function upload(string $content)
    {
        $file = UploadedFile::fake()->createWithContent('test.pdf', $content);

        return $this->actingAs(User::factory()->create())->post(route('pdf-check.check'), ['pdf' => $file]);
    }
}