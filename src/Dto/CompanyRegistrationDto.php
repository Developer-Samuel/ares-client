<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto;

use DeveloperSamuel\AresClient\Enum\RegistrationStatus;

final readonly class CompanyRegistrationDto
{
    /**
     * @param RegistrationStatus $statusRos
     * @param RegistrationStatus $statusVr
     * @param RegistrationStatus $statusRes
     * @param RegistrationStatus $statusRzp
     * @param RegistrationStatus $statusNrpzs
     * @param RegistrationStatus $statusRcns
     * @param RegistrationStatus $statusSzr
     * @param RegistrationStatus $statusDph
     * @param RegistrationStatus $statusSkDph
     * @param RegistrationStatus $statusSd
     * @param RegistrationStatus $statusIr
     * @param RegistrationStatus $statusCeu
     * @param RegistrationStatus $statusRs
     * @param RegistrationStatus $statusRed
     * @param RegistrationStatus $statusMonitor
    */
    public function __construct(
        public RegistrationStatus $statusRos,
        public RegistrationStatus $statusVr,
        public RegistrationStatus $statusRes,
        public RegistrationStatus $statusRzp,
        public RegistrationStatus $statusNrpzs,
        public RegistrationStatus $statusRcns,
        public RegistrationStatus $statusSzr,
        public RegistrationStatus $statusDph,
        public RegistrationStatus $statusSkDph,
        public RegistrationStatus $statusSd,
        public RegistrationStatus $statusIr,
        public RegistrationStatus $statusCeu,
        public RegistrationStatus $statusRs,
        public RegistrationStatus $statusRed,
        public RegistrationStatus $statusMonitor
    ) {}
}
 