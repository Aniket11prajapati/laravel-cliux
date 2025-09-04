<?php

namespace aniket\CliUX;

use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class CliUXManager
{
    protected $output;

    public function __construct()
    {
        $this->output = new ConsoleOutput();
    }

    // Banner
    public function banner(string $msg): void
    {
        $line = str_repeat("=", strlen($msg) + 8);
        $this->output->writeln("<info>$line</info>");
        $this->output->writeln("<info>||   $msg   ||</info>");
        $this->output->writeln("<info>$line</info>");
    }

    // Messages
    public function success(string $msg): void
    {
        $this->output->writeln("<fg=green;options=bold>✔ $msg</>");
    }

    public function error(string $msg): void
    {
        $this->output->writeln("<fg=red;options=bold>✘ $msg</>");
    }

    public function warn(string $msg): void
    {
        $this->output->writeln("<fg=yellow;options=bold>⚠ $msg</>");
    }

    public function info(string $msg): void
    {
        $this->output->writeln("<fg=blue;options=bold>ℹ $msg</>");
    }

    // Input
    public function input(string $question, bool $required = false): string
    {
        $this->output->write("$question: ");
        $answer = trim(fgets(STDIN));

        if ($required && $answer === '') {
            return $this->input($question, $required);
        }
        return $answer;
    }

    // Confirm (yes/no)
    public function confirm(string $question, bool $default = true): bool
    {
        $defStr = $default ? 'Y/n' : 'y/N';
        $this->output->write("$question [$defStr]: ");
        $answer = strtolower(trim(fgets(STDIN)));

        if ($answer === '') return $default;
        return in_array($answer, ['y', 'yes']);
    }

    // Select (single)
    public function select(string $question, array $options): string
    {
        $this->output->writeln($question);
        foreach ($options as $i => $opt) {
            $this->output->writeln("  [".($i+1)."] $opt");
        }
        $this->output->write("Choose (1-".count($options)."): ");
        $choice = (int) trim(fgets(STDIN));
        return $options[$choice - 1] ?? $options[0];
    }

    // MultiSelect
    public function multiSelect(string $question, array $options): array
    {
        $this->output->writeln($question);
        foreach ($options as $i => $opt) {
            $this->output->writeln("  [".($i+1)."] $opt");
        }
        $this->output->write("Choose multiple (comma separated): ");
        $input = trim(fgets(STDIN));
        $indexes = array_map('intval', explode(',', $input));
        $result = [];
        foreach ($indexes as $i) {
            if (isset($options[$i - 1])) {
                $result[] = $options[$i - 1];
            }
        }
        return $result;
    }

    // Progress Bar
    public function progress(string $msg, int $max): ProgressBar
    {
        $this->output->writeln($msg);
        $bar = new ProgressBar($this->output, $max);
        $bar->start();
        return $bar;
    }

    // Table
    public function table(array $headers, array $rows): void
    {
        $table = new Table($this->output);
        $table->setHeaders($headers)->setRows($rows)->render();
    }
}
