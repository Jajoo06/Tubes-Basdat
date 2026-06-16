<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateMongoCollections extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mongodb:create-collections';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create MongoDB collections and indexes used by the application';

    public function handle()
    {
        $this->info('Starting MongoDB collections creation...');

        $dbName = env('DB_DATABASE');
        if (empty($dbName)) {
            $this->error('DB_DATABASE env not set. Aborting.');
            return 1;
        }

        $client = DB::connection('mongodb')->getMongoClient();
        $database = $client->selectDatabase($dbName);

        $collections = [
            'users',
            'beritas',
            'berita_comments',
            'berita_likes',
            'buatlaporan',
            'notifications',
            'feedbacks',
            'sessions',
            'password_reset_tokens',
        ];

        foreach ($collections as $c) {
            try {
                $database->createCollection($c);
                $this->info("Created collection: {$c}");
            } catch (\MongoDB\Driver\Exception\RuntimeException $e) {
                // Collection may already exist
                $this->warn("Collection {$c} may already exist: " . $e->getMessage());
            } catch (\Exception $e) {
                $this->warn("Could not create collection {$c}: " . $e->getMessage());
            }
        }

        // Create indexes
        try {
            $beritaLikes = $database->selectCollection('berita_likes');
            $beritaLikes->createIndex(['berita_id' => 1, 'user_id' => 1], ['unique' => true]);
            $this->info('Created unique index on berita_likes: (berita_id, user_id)');

            $beritaComments = $database->selectCollection('berita_comments');
            $beritaComments->createIndex(['berita_id' => 1]);
            $beritaComments->createIndex(['user_id' => 1]);
            $this->info('Created indexes on berita_comments');

            $beritas = $database->selectCollection('beritas');
            $beritas->createIndex(['created_at' => -1]);
            $this->info('Created index on beritas.created_at');

            $buatlaporan = $database->selectCollection('buatlaporan');
            $buatlaporan->createIndex(['user_id' => 1]);
            $this->info('Created index on buatlaporan.user_id');

            $notifications = $database->selectCollection('notifications');
            $notifications->createIndex(['user_id' => 1]);
            $this->info('Created index on notifications.user_id');

            $users = $database->selectCollection('users');
            $users->createIndex(['email' => 1], ['unique' => true]);
            $this->info('Created unique index on users.email');
        } catch (\Exception $e) {
            $this->warn('Index creation warning: ' . $e->getMessage());
        }

        $this->info('MongoDB collections and indexes setup completed.');
        return 0;
    }
}
