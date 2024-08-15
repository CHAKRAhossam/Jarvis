<?php

namespace App\Service;

use App\Entity\Crontab;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\When;
use Symfony\Component\Filesystem\Exception\IOExceptionInterface;
use Symfony\Component\Filesystem\Filesystem;

class CrontabService
{
    private Filesystem $filesystem;
    private EntityManagerInterface $entityManager;

    public function __construct(Filesystem $filesystem, EntityManagerInterface $entityManager)
    {
        $this->filesystem = $filesystem;
        $this->entityManager = $entityManager;
    }

    private function formatCronDetails(Crontab $crontab): string
    {
        return "# Site: " . $crontab->getSite()->getHost() . PHP_EOL .
               $crontab->getTiming() . ' ' . $crontab->getDefaultUser() . ' ' .
               $crontab->getCmdLine() . ' >> ' . $crontab->getLogPath() . ' 2>&1' . PHP_EOL. PHP_EOL;
    }

    public function clearAndRepopulateCronFiles(): void
    {
        $cronDirPath = __DIR__ . '/../../public/data/';
        $serverFolders = glob($cronDirPath . '*');
    
        $crontabRepository = $this->entityManager->getRepository(Crontab::class);
        $crontabs = $crontabRepository->findAll();
    
        $servers = [];
        foreach ($crontabs as $crontab) {
            $serverName = $crontab->getServer()->getHost();
            if (!isset($servers[$serverName])) {
                $servers[$serverName] = [];
            }
            $servers[$serverName][] = $crontab;
        }
    
        if (!file_exists($cronDirPath)) {
            $this->filesystem->mkdir($cronDirPath);
        }

        foreach ($serverFolders as $serverFolder){
            $serverFolder = basename($serverFolder);
            $serverFolderPath = $cronDirPath . $serverFolder;
            $cronFilePath = $serverFolderPath . '/cron.txt';
            if (!isset($servers[$serverFolder])) {
                if (file_exists($cronFilePath)) {
                    $this->filesystem->dumpFile($cronFilePath, '');
                }
            }
        }

        foreach ($servers as $serverName => $crontabsForServer) {
            $serverFolderPath = $cronDirPath . $serverName;
            $cronFilePath = $serverFolderPath . '/cron.txt';
            if (!file_exists($serverFolderPath)) {
                $this->filesystem->mkdir($serverFolderPath);
            }

            if (file_exists($cronFilePath)) {
                $this->filesystem->dumpFile($cronFilePath, '');
                $cronEntries = "# This is an auto-generated cron file for server: " . $serverName . PHP_EOL;
                foreach ($crontabsForServer as $crontab) {
                    $cronEntries .= $this->formatCronDetails($crontab);
                }
                $this->filesystem->dumpFile($cronFilePath, $cronEntries);
            }
            else{
                $cronEntries = "# This is an auto-generated cron file for server: " . $serverName . PHP_EOL;
                foreach ($crontabsForServer as $crontab) {
                    $cronEntries .= $this->formatCronDetails($crontab);
                }
                $this->filesystem->dumpFile($cronFilePath, $cronEntries);
            }
        }
    }
}