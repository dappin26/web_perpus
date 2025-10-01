<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\User;
use App\Models\Loan;

class BooksAndCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some sample categories and genres
        $categories = ['Fiksi', 'Non-Fiksi', 'Referensi', 'Pendidikan', 'Sastra', 'Anak-anak'];
        $genres = [
            'Novel', 'Cerpen', 'Puisi', 'Drama', 'Biografi', 'Sejarah', 'Sains', 
            'Teknologi', 'Psikologi', 'Filsafat', 'Bisnis', 'Motivasi', 'Komik'
        ];
        
        // Create 20 sample books with different categories and genres
        for ($i = 1; $i <= 20; $i++) {
            $category = $categories[array_rand($categories)];
            $genre = $genres[array_rand($genres)];
            
            Book::create([
                'judul' => 'Buku ' . $i . ': ' . $this->generateRandomTitle(),
                'pengarang' => $this->getRandomAuthor(),
                'penerbit' => $this->getRandomPublisher(),
                'foto' => '/images/books/sample' . ($i % 5 + 1) . '.jpg',
                'sinopsis' => $this->generateRandomSynopsis(),
                'status' => Book::STATUS_TERSEDIA,
                'kategori' => $category,
                'genre' => $genre,
                'tahun_terbit' => rand(2000, 2024),
                'isbn' => '978-' . rand(100000000, 999999999),
            ]);
        }
    }
    
    private function generateRandomTitle()
    {
        $adjectives = ['Misterius', 'Menakjubkan', 'Luar Biasa', 'Fantastis', 'Memikat', 'Mendebarkan'];
        $nouns = ['Petualangan', 'Perjalanan', 'Misteri', 'Kisah', 'Rahasia', 'Penemuan', 'Kehidupan'];
        
        return $adjectives[array_rand($adjectives)] . ' ' . $nouns[array_rand($nouns)];
    }
    
    private function getRandomAuthor()
    {
        $authors = [
            'Andrea Hirata', 'Pramoedya Ananta Toer', 'Tere Liye', 'Dee Lestari', 
            'Eka Kurniawan', 'Ayu Utami', 'Leila S. Chudori', 'Faisal Basri'
        ];
        
        return $authors[array_rand($authors)];
    }
    
    private function getRandomPublisher()
    {
        $publishers = [
            'Gramedia Pustaka Utama', 'Bentang Pustaka', 'Mizan', 'Republika', 
            'Gagas Media', 'Erlangga', 'Kompas Books', 'Noura Books'
        ];
        
        return $publishers[array_rand($publishers)];
    }
    
    private function generateRandomSynopsis()
    {
        $parts = [
            'Buku ini menceritakan tentang perjalanan hidup seorang karakter yang luar biasa.',
            'Dalam sebuah dunia yang penuh dengan tantangan dan petualangan.',
            'Kisah ini akan membawa pembaca melalui berbagai pengalaman yang memikat.',
            'Dengan gaya penulisan yang khas, penulis menggambarkan kehidupan yang penuh warna.',
            'Sebuah kisah yang akan membuat pembaca terhanyut dalam alur cerita yang mendebarkan.',
            'Buku ini mengeksplorasi tema-tema universal seperti cinta, persahabatan, dan perjuangan.'
        ];
        
        // Combine 3 random parts
        $randomParts = array_rand($parts, 3);
        return $parts[$randomParts[0]] . ' ' . $parts[$randomParts[1]] . ' ' . $parts[$randomParts[2]];
    }
}
