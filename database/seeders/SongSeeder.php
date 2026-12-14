<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Collection;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

// Tikai tautasdziesmas un dziesmas, kas vecākas par 100 gadiem, jo repozitorijs ir publisks.
class SongSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [];
        foreach (['Folk', 'Latvian folk', 'Christmas', 'Hymn'] as $name) {
            $genres[$name] = Genre::create(['name' => $name]);
        }

        $artists = [];
        foreach ([
            'Traditional' => 'Songs passed on by people for hundreds of years. No one knows who wrote them first.',
            'Latviešu tautasdziesma' => 'Latvian folk songs. Most of them were collected by Krišjānis Barons.',
            'Stephen Foster' => 'American songwriter, 1826 to 1864.',
            'Franz Xaver Gruber' => 'Austrian teacher and organist who wrote the music of Silent Night in 1818.',
            'James Lord Pierpont' => 'American songwriter. He wrote Jingle Bells in 1857.',
            'John Newton' => 'English writer of the hymn Amazing Grace, 1779.',
        ] as $name => $bio) {
            $artists[$name] = Artist::create(['name' => $name, 'bio' => $bio]);
        }

        $covers = $this->copyCovers();

        $songs = [];
        foreach ($this->songs() as $i => $data) {
            $songs[$data['title']] = Song::create([
                ...$data,
                'artist_id' => $artists[$data['artist_id']]->id,
                'genre_id' => $genres[$data['genre_id']]->id,
                'cover' => $covers[$i % count($covers)],
                'views' => 40 - $i * 3,
            ]);
        }

        $this->collection('First Songs for Beginners', 'Two or three chords each. Start here.', $covers[0], $songs, ['Oh! Susanna', 'Pūt, vējiņi', 'Jingle Bells', 'Amazing Grace']);
        $this->collection('Campfire Songs', 'Easy to sing together outside.', $covers[1], $songs, ['House of the Rising Sun', 'Oh! Susanna', 'Scarborough Fair', 'Auld Lang Syne']);
        $this->collection('Latvian Folk', 'Latviešu tautasdziesmas ģitārai.', $covers[2], $songs, ['Pūt, vējiņi', 'Rīga dimd']);
        $this->collection('Christmas', 'For the winter evenings.', $covers[5], $songs, ['Silent Night', 'Jingle Bells']);
    }

    /** Iekopē SVG vākus public diskā un atgriež to ceļus. */
    private function copyCovers(): array
    {
        $paths = [];
        foreach (['lake', 'forest', 'sand', 'snow', 'dusk', 'night'] as $name) {
            $path = "songs/cover-{$name}.svg";
            Storage::disk('public')->put($path, file_get_contents(database_path("seeders/covers/{$name}.svg")));
            $paths[] = $path;
        }

        return $paths;
    }

    private function collection(string $title, string $description, string $cover, array $songs, array $titles): void
    {
        $collection = Collection::create(['title' => $title, 'description' => $description, 'cover' => $cover]);
        foreach ($titles as $position => $songTitle) {
            $collection->songs()->attach($songs[$songTitle]->id, ['position' => $position + 1]);
        }
    }

    private function songs(): array
    {
        return [
            [
                'title' => 'Scarborough Fair', 'artist_id' => 'Traditional', 'genre_id' => 'Folk',
                'difficulty' => 'beginner', 'key' => 'Am', 'tempo' => 92, 'strumming' => 'D DU DU', 'is_featured' => true,
                'sheet' => <<<'TXT'
                [Verse]
                Am            G          Am
                Are you going to Scarborough Fair?
                C       Am   D        Am
                Parsley, sage, rosemary and thyme
                Am           C          G
                Remember me to one who lives there
                Am        G         Am
                She once was a true love of mine
                TXT,
            ],
            [
                'title' => 'Pūt, vējiņi', 'artist_id' => 'Latviešu tautasdziesma', 'genre_id' => 'Latvian folk',
                'difficulty' => 'absolute_beginner', 'key' => 'Am', 'tempo' => 80, 'strumming' => 'D D DU',
                'sheet' => <<<'TXT'
                [Verse]
                Am          Dm
                Pūt, vējiņi, dzen laiviņu,
                E           Am
                Aizdzen mani Kurzemē.
                Am            Dm
                Kurzemniece man solīja
                E            Am
                Sav' meitiņu malējiņu.
                TXT,
            ],
            [
                'title' => 'Rīga dimd', 'artist_id' => 'Latviešu tautasdziesma', 'genre_id' => 'Latvian folk',
                'difficulty' => 'beginner', 'key' => 'D', 'tempo' => 110, 'strumming' => 'D DU',
                'sheet' => <<<'TXT'
                [Verse]
                D          A
                Rīga dimd, Rīga dimd,
                A              D
                Kas to Rīgu dimdināja?
                D             A
                Sešas meitas pa pulciņu
                A              D
                Ar kājiņu dancodamas.
                TXT,
            ],
            [
                'title' => 'House of the Rising Sun', 'artist_id' => 'Traditional', 'genre_id' => 'Folk',
                'difficulty' => 'intermediate', 'key' => 'Am', 'tempo' => 76, 'strumming' => 'D DU DU DU',
                'sheet' => <<<'TXT'
                [Verse]
                Am    C       D        F
                There is a house in New Orleans
                Am       C        E
                They call the Rising Sun
                Am     C       D         F
                And it's been the ruin of many a poor boy
                Am      E       Am
                And God, I know I'm one
                TXT,
            ],
            [
                'title' => 'Greensleeves', 'artist_id' => 'Traditional', 'genre_id' => 'Folk',
                'difficulty' => 'intermediate', 'key' => 'Am', 'tempo' => 90, 'strumming' => 'D DU D',
                'sheet' => <<<'TXT'
                [Verse]
                Am         G          Am        E
                Alas, my love, you do me wrong
                Am         G          E
                To cast me off discourteously
                [Chorus]
                C          G          Am        E
                Greensleeves was all my joy
                C          G          E    Am
                And who but my lady Greensleeves
                TXT,
            ],
            [
                'title' => 'Amazing Grace', 'artist_id' => 'John Newton', 'genre_id' => 'Hymn',
                'difficulty' => 'beginner', 'key' => 'G', 'tempo' => 72, 'strumming' => 'D DU DU',
                'sheet' => <<<'TXT'
                [Verse]
                G             C         G
                Amazing grace, how sweet the sound
                G                    D
                That saved a wretch like me
                G              C        G
                I once was lost, but now am found
                Em         D       G
                Was blind, but now I see
                TXT,
            ],
            [
                'title' => 'Oh! Susanna', 'artist_id' => 'Stephen Foster', 'genre_id' => 'Folk',
                'difficulty' => 'absolute_beginner', 'key' => 'C', 'tempo' => 120, 'year' => 1848, 'strumming' => 'D DU',
                'sheet' => <<<'TXT'
                [Verse]
                C
                I come from Alabama
                                  G
                With my banjo on my knee
                C
                I'm going to Louisiana
                       G            C
                My true love for to see
                [Chorus]
                F              C           G
                Oh! Susanna, oh don't you cry for me
                C
                For I come from Alabama
                       G             C
                With my banjo on my knee
                TXT,
            ],
            [
                'title' => 'Silent Night', 'artist_id' => 'Franz Xaver Gruber', 'genre_id' => 'Christmas',
                'difficulty' => 'beginner', 'key' => 'C', 'tempo' => 66, 'year' => 1818, 'strumming' => 'D DU DU',
                'sheet' => <<<'TXT'
                [Verse]
                C
                Silent night, holy night
                G               C
                All is calm, all is bright
                F                C
                Round yon virgin mother and child
                F                  C
                Holy infant so tender and mild
                G                  C
                Sleep in heavenly peace
                TXT,
            ],
            [
                'title' => 'Jingle Bells', 'artist_id' => 'James Lord Pierpont', 'genre_id' => 'Christmas',
                'difficulty' => 'absolute_beginner', 'key' => 'G', 'tempo' => 130, 'year' => 1857, 'strumming' => 'D DU DU',
                'sheet' => <<<'TXT'
                [Chorus]
                G
                Jingle bells, jingle bells
                C           G
                Jingle all the way
                C              G
                Oh what fun it is to ride
                A                D
                In a one-horse open sleigh
                TXT,
            ],
            [
                'title' => 'Auld Lang Syne', 'artist_id' => 'Traditional', 'genre_id' => 'Folk',
                'difficulty' => 'beginner', 'key' => 'G', 'tempo' => 84, 'year' => 1788, 'strumming' => 'D D DU',
                'sheet' => <<<'TXT'
                [Verse]
                G                    D
                Should auld acquaintance be forgot
                G             C
                And never brought to mind?
                G                  D
                Should auld acquaintance be forgot
                Em         C      D     G
                And days of auld lang syne?
                TXT,
            ],
        ];
    }
}
