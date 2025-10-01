<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create test user (student)
        User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create sample books
        $books = [
            [
                'judul' => 'Harry Potter and the Philosopher\'s Stone',
                'pengarang' => 'J.K. Rowling',
                'penerbit' => 'Bloomsbury',
                'foto' => 'https://m.media-amazon.com/images/I/51UoqRAxwEL._SY291_BO1,204,203,200_QL40_FMwebp_.jpg',
                'sinopsis' => 'Kisah seorang anak yatim piatu yang menemukan bahwa dia adalah seorang penyihir dan mulai belajar di Sekolah Sihir Hogwarts.',
                'status' => Book::STATUS_TERSEDIA,
                'kategori' => 'Fiksi',
                'genre' => 'Fantasi',
                'tahun_terbit' => '1997',
                'isbn' => '978-0747532743',
            ],
            [
                'judul' => 'To Kill a Mockingbird',
                'pengarang' => 'Harper Lee',
                'penerbit' => 'J. B. Lippincott & Co.',
                'foto' => 'https://m.media-amazon.com/images/I/41j-s9fHJcL._SY291_BO1,204,203,200_QL40_FMwebp_.jpg',
                'sinopsis' => 'Novel tentang rasisme dan ketidakadilan di kota kecil Amerika Selatan, diceritakan melalui mata seorang gadis kecil bernama Scout Finch.',
                'status' => Book::STATUS_TERSEDIA,
                'kategori' => 'Fiksi',
                'genre' => 'Drama',
                'tahun_terbit' => '1960',
                'isbn' => '978-0061120084',
            ],
            [
                'judul' => '1984',
                'pengarang' => 'George Orwell',
                'penerbit' => 'Secker & Warburg',
                'foto' => 'https://m.media-amazon.com/images/I/519zR2oIlmL._SY291_BO1,204,203,200_QL40_FMwebp_.jpg',
                'sinopsis' => 'Novel distopia tentang totalitarianisme, pengawasan pemerintah, dan penindasan kebebasan berpikir dan berekspresi.',
                'status' => Book::STATUS_TERSEDIA,
                'kategori' => 'Fiksi',
                'genre' => 'Distopia',
                'tahun_terbit' => '1949',
                'isbn' => '978-0451524935',
            ],
            [
                'judul' => 'The Great Gatsby',
                'pengarang' => 'F. Scott Fitzgerald',
                'penerbit' => 'Charles Scribner\'s Sons',
                'foto' => 'https://m.media-amazon.com/images/I/41bgiGplMlL._SY291_BO1,204,203,200_QL40_FMwebp_.jpg',
                'sinopsis' => 'Kisah tentang kekayaan, ambisi, dan cinta yang tak terbalas di era Jazz Age Amerika.',
                'status' => Book::STATUS_TERSEDIA,
                'kategori' => 'Fiksi',
                'genre' => 'Klasik',
                'tahun_terbit' => '1925',
                'isbn' => '978-0743273565',
            ],
            [
                'judul' => 'Pemrograman Web dengan PHP dan MySQL',
                'pengarang' => 'Betha Sidik',
                'penerbit' => 'Informatika',
                'foto' => 'https://cdn.gramedia.com/uploads/items/9789792947472_Pemrograman-Web-dengan-PHP-7.jpg',
                'sinopsis' => 'Buku ini mengajarkan cara membuat aplikasi web menggunakan PHP dan database MySQL untuk pemula.',
                'status' => Book::STATUS_TERSEDIA,
                'kategori' => 'Pendidikan',
                'genre' => 'Teknologi',
                'tahun_terbit' => '2017',
                'isbn' => '978-6020297415',
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
        
        // Run the additional books and categories seeder
        $this->call([
            BooksAndCategoriesSeeder::class,
        ]);
    }
}
