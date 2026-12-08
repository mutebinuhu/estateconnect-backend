<?php
namespace App\Services;

use App\Repositories\ImportedPropertyRepository;

class PropertyImportService
{
    public function __construct(private PropertyIntegrationService $integration, private ImportedPropertyRepository $repository)
    {
       
    }
    public function import(string $provider): array
    {
        $properties = $this->integration->importProperties();

        $results = [
            'imported' => 0,
            'skipped' => 0
        ];

        foreach ($properties as $property) {
            $saved = $this->repository->save($provider, $property);

            if ($saved) {
                $results['imported']++;
            } else {
                $results['skipped']++;
            }
        }

        return $results;
    }
}