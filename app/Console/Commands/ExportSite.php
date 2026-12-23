<?php

namespace App\Console\Commands;

use App\Preview\SiteExporter;
use Illuminate\Console\Command;
use Throwable;

/** Saves the public pages as files for a static preview of the front end. */
final class ExportSite extends Command
{
    protected $signature = 'site:export {--to= : The folder to write, by default `preview` beside the project} {--url= : The web address of the preview, for whole links} {--relative : Write every link from its page, so the folder works in any subfolder or opened from a disk}';

    protected $description = 'Save every public page, in both languages, as files to put on a static host';

    public function handle(SiteExporter $exporter): int
    {
        $to = $this->option('to');
        $url = $this->option('url');
        $folder = is_string($to) && $to !== '' ? $to : dirname(base_path()).DIRECTORY_SEPARATOR.'preview';

        $relative = (bool) $this->option('relative');

        if ($relative && is_string($url) && $url !== '') {
            $this->error('Choose one: --relative makes links from each page, --url makes them whole.');

            return self::FAILURE;
        }

        if (is_string($url) && $url !== '' && preg_match('#^https://[a-z0-9.-]+(?::\d+)?$#i', rtrim($url, '/')) !== 1) {
            $this->error('The address must start with https:// and name only the host, for example https://mbyg-preview.netlify.app');

            return self::FAILURE;
        }

        try {
            $made = $exporter->export($folder, is_string($url) && $url !== '' ? $url : null, $relative);
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("Saved {$made['pages']} pages and {$made['files']} files in $folder");
        $this->line($relative ? 'Every link is written from its page, so the folder works wherever it is put.' : ($url === null ? 'Links start from the root of the host. For links that carry the whole address, run again with --url, and for a subfolder with --relative.' : "Links carry $url."));

        return self::SUCCESS;
    }
}
