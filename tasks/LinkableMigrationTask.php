<?php

namespace Dynamic\Link\Task;

use gorriecoe\Link\Models\Link;
use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\Subsites\Model\Subsite;

class LinkableMigrationTask extends BuildTask
{
    private PolyOutput $output;

    /**
     * @var string
     */
    protected string $title = 'Linkable to SilverStripe Link Migration';

    /**
     * @var string
     */
    protected static string $description = 'Migrate Linkable Link records to SilverStripe Link';

    /**
     * @var string
     */
    private static $commandName = 'LinkableMigrationTask';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $this->output = $output;

        if (class_exists(Subsite::class)) {
            // disable the subsite filter because it returns null otherwise
            $initialSubsiteFilter = Subsite::$disable_subsite_filter;
            Subsite::$disable_subsite_filter = true;
        }

        $this->migrateLinks();

        if (class_exists(Subsite::class)) {
            // reset the subsite filter to what it was
            Subsite::$disable_subsite_filter = $initialSubsiteFilter;
        }

        return Command::SUCCESS;
    }

    /**
     *
     */
    public function migrateLinks()
    {
        $links = \Sheadawson\Linkable\Models\Link::get();
        $ct = 0;
        foreach ($links as $link) {
            $object = $link->newClassInstance(Link::class);
            $object->write();
            $this->write_message("{$object->Title} updated.");
            $ct++;
        }
        $this->write_message("{$ct} records updated.");
    }

    /**
     * @param string $message
     */
    protected function write_message($message)
    {
        $this->output->writeln($message);
    }
}
