<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = ['ar', 'es', 'fr', 'hi', 'ru', 'zh'];

        $books = [
            [
                'name' => 'Luna (Unicorn)',
                'slug' => 'luna',
                'image' => 'uploads/books/images/luna.jpeg',
                'book_pdf' => 'uploads/books/pdfs/luna.pdf',
                'translation_image_ext' => 'jpg',
            ],
            [
                'name' => 'Oscar (Monkey)',
                'slug' => 'oscar',
                'image' => 'uploads/books/images/oscar.jpeg',
                'book_pdf' => 'uploads/books/pdfs/oscar.pdf',
                'translation_image_ext' => 'jpg',
            ],
            [
                'name' => 'Lily (Fox)',
                'slug' => 'lily',
                'image' => 'uploads/books/images/lily.jpeg',
                'book_pdf' => 'uploads/books/pdfs/lily.pdf',
                'translation_image_ext' => 'jpg',
            ],
            [
                'name' => 'Rocket (Dog)',
                'slug' => 'rocket',
                'image' => null,
                'book_pdf' => 'uploads/books/pdfs/rocket.pdf',
                'translation_image_ext' => null,
            ],
            [
                'name' => 'Daisy',
                'slug' => 'daisy',
                'image' => 'uploads/books/images/daisy.jpg',
                'book_pdf' => 'uploads/books/pdfs/daisy.pdf',
                'translation_image_ext' => 'png',
            ],
            [
                'name' => 'Milo',
                'slug' => 'milo',
                'image' => null,
                'book_pdf' => 'uploads/books/pdfs/milo.pdf',
                'translation_image_ext' => null,
            ],
            [
                'name' => "Rosie's Ant",
                'slug' => 'rosie',
                'image' => null,
                'book_pdf' => 'uploads/books/pdfs/rosie.pdf',
                'translation_image_ext' => null,
            ],
            [
                'name' => 'Leo',
                'slug' => 'leo',
                'image' => null,
                'book_pdf' => 'uploads/books/pdfs/leo.pdf',
                'translation_image_ext' => null,
            ],
        ];

        foreach ($books as $data) {
            $book = Book::updateOrCreate(
                ['name' => $data['name']],
                [
                    'image' => $data['image'],
                    'book_pdf' => $data['book_pdf'],
                ]
            );

            foreach ($locales as $locale) {
                $translationImage = $data['translation_image_ext']
                    ? "uploads/books/images/{$data['slug']}_{$locale}.{$data['translation_image_ext']}"
                    : null;

                $book->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'image' => $translationImage,
                        'book_pdf' => "uploads/books/pdfs/{$data['slug']}_{$locale}.pdf",
                    ]
                );
            }
        }
    }
}
