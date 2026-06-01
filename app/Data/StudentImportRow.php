<?php

namespace App\Data;

final readonly class StudentImportRow
{
    public function __construct(
        public string $serviceNumber,
        public string $firstName,
        public ?string $middleName,
        public string $lastName,
        public ?string $phone = null,
        public ?string $phoneNumber = null,
        public ?string $email = null,
        public ?string $enrollmentNumber = null,

        // personal fields
        public ?string $sex = null,
        public ?string $dateOfBirth = null,

        // military/service
        public ?string $armOfService = null,
        public ?string $rank = null,
        public ?string $corp = null,
        public ?string $formation = null,
        public ?string $dateOfEc = null,

        // details
        public ?string $bloodGroup = null,
        public ?string $religion = null,
        public ?string $qualifications = null,

        // address/banking
        public ?string $address = null,
        public ?string $state = null,
        public ?string $lga = null,
        public ?string $bankName = null,
        public ?string $bankAccountNumber = null,

        // next of kin
        public ?string $nokName = null,
        public ?string $nokPhoneNumber = null,
        public ?string $nokRelationship = null,
        public ?string $nokAddress = null,

        // passport
        public ?string $passport = null,
    ) {}
}
