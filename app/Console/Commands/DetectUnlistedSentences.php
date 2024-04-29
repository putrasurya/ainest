<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class DetectUnlistedSentences extends Command
{
    protected $signature = 'app:detect-unlisted-sentences';

    public function handle()
    {
        $this->info('Detecting unlisted sentences...');

        // check if en.json exists and put all keys in en.json to $enKeys
        $enKeys = $this->getEnKeys();

        // check all sentences in all files which contain inside __('<sentence>') and put all sentences in $allSentences
        $allSentences = $this->getAllSentences();

        // check if there are any sentences in $allSentences that are not in $enKeys
        $unlistedSentences = array_unique(array_diff($allSentences, $enKeys));

        if (empty($unlistedSentences)) {
            $this->info('All sentences are listed in en.json');
        } else {
            $this->info('Unlisted sentences:');
            $this->table(['Sentences'], array_map(fn($sentence) => [$sentence], $unlistedSentences));
        }

        // if there are any unlisted sentences, store them in en.json as keys and values
        if (!empty($unlistedSentences)) {
            $this->storeUnlistedSentences($unlistedSentences);
        }

        $this->info('Successfully detected unlisted sentences and stored in en.json.');
    }

    protected function getEnKeys()
    {
        $filePath = lang_path('en.json');

        if (!file_exists($filePath)) {
            throw new \Exception('Error: reference file ' . $filePath . ' does not exist');
        }

        $en = json_decode(file_get_contents($filePath), true);

        return array_keys($en);
    }

    protected function getAllSentences()
    {
        $allSentences = [];

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path('resources/views')));
        $files = [];
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path('Livewire')));
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path('extensions')));
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        foreach ($files as $file) {
            $content = file_get_contents($file);

            preg_match_all('/__\((\'|")(.*?)(\'|")\)/', $content, $matches);
            $allSentences = array_merge($allSentences, $matches[2]);

            preg_match_all('/\/\*__\(\*\/(\'|")(.*?)(\'|")\/\*\)\*\//', $content, $matches);
            $allSentences = array_merge($allSentences, $matches[2]);
        }

        return $allSentences;
    }

    protected function storeUnlistedSentences($unlistedSentences)
    {
        $filePath = lang_path('en.json');

        $en = json_decode(file_get_contents($filePath), true);

        foreach ($unlistedSentences as $sentence) {
            $en[$sentence] = $sentence;
        }

        file_put_contents($filePath, json_encode($en, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    }
}