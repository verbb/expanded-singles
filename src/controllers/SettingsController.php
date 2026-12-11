<?php
namespace verbb\expandedsingles\controllers;

use verbb\base\controllers\SettingsController as BaseSettingsController;

class SettingsController extends BaseSettingsController
{
    // Protected Methods
    // =========================================================================

    protected function prepareSubmittedSettings(array $settings): array
    {
        if (array_key_exists('singleLabels', $settings)) {
            $settings['singleLabels'] = $this->_normalizeSingleLabels($settings['singleLabels']);
        }

        return $settings;
    }


    // Private Methods
    // =========================================================================

    /**
     * The settings table posts one row per single, keyed by section handle. Store only the
     * labels that were filled in, so a blank row falls back to the section name.
     */
    private function _normalizeSingleLabels(mixed $rows): array
    {
        $singleLabels = [];

        if (!is_array($rows)) {
            return $singleLabels;
        }

        foreach ($rows as $handle => $row) {
            $label = is_array($row) ? ($row['label'] ?? null) : $row;
            $label = is_string($label) ? trim($label) : '';

            if ($label !== '') {
                $singleLabels[(string)$handle] = $label;
            }
        }

        return $singleLabels;
    }
}
