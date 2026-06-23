<?php

namespace GoldRush\Tasks;

use RuntimeException;

class SampleTask extends BaseTask {

    /**
     * SampleTask command
     *
     * @param array $args
     * @return mixed
     */
    public function command($args)
    {
        // Access items in container
        $settings = $this->ci->get('settings');

        // Throw if no arguments provided
        if (empty($args)) {
            throw new RuntimeException("No arguments passed to command\n");
        }

        $firstArg = $args[0];

        // Output the first argument
        return $firstArg;
    }
}
