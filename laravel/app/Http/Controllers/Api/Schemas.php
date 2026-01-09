<?php

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

/**
 * Reusable OpenAPI schemas for API documentation
 */
#[OA\Schema(
    schema: 'User',
    type: 'object',
    description: 'Platform user. Can be a participant, race organizer, club manager or administrator.',
    properties: [
        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', description: 'Unique user identifier (format: USR followed by digits)'),
        new OA\Property(property: 'user_email', type: 'string', format: 'email', example: 'jean.dupont@example.com', description: 'User email address (unique in the system, used for login)'),
        new OA\Property(property: 'user_firstname', type: 'string', example: 'Jean', description: 'User first name'),
        new OA\Property(property: 'user_name', type: 'string', example: 'DUPONT', description: 'User last name (generally in uppercase)'),
        new OA\Property(property: 'user_birth_date', type: 'string', format: 'date', example: '1990-05-15', nullable: true, description: 'User date of birth (format: YYYY-MM-DD). Used to calculate age and determine race eligibility'),
        new OA\Property(property: 'user_phone', type: 'string', example: '0612345678', nullable: true, description: 'User phone number (French format)'),
        new OA\Property(property: 'user_address', type: 'string', example: '123 Rue de la Paix', nullable: true, description: 'User complete postal address (street number and name)'),
        new OA\Property(property: 'user_city', type: 'string', example: 'Paris', nullable: true, description: 'User city of residence'),
        new OA\Property(property: 'user_postal_code', type: 'string', example: '75001', nullable: true, description: 'User postal code'),
        new OA\Property(property: 'user_country', type: 'string', example: 'France', nullable: true, description: 'User country of residence'),
        new OA\Property(property: 'user_medical_doc_path', type: 'string', example: 'medical_docs/USR001_certificate.pdf', nullable: true, description: 'Relative path to user medical certificate (required to participate in competitions)'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'User account creation date and time (ISO 8601 format)'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Last account modification date and time (ISO 8601 format)'),
    ]
)]
#[OA\Schema(
    schema: 'Club',
    type: 'object',
    description: 'Orienteering club. Organization that groups licensed members and can organize raid events. Each club is managed by a club manager.',
    properties: [
        new OA\Property(property: 'club_id', type: 'integer', example: 1, description: 'Unique club identifier (auto-incremented)'),
        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', description: 'Identifier of the club manager. This user has management rights over the club and can organize raid events'),
        new OA\Property(property: 'club_name', type: 'string', example: 'Club Orientation Paris', description: 'Official club name (maximum 255 characters)'),
        new OA\Property(property: 'club_address', type: 'string', example: '10 Avenue des Sports', nullable: true, description: 'Address of the club headquarters or office location'),
        new OA\Property(property: 'club_postal_code', type: 'string', example: '75015', nullable: true, description: 'Club postal code'),
        new OA\Property(property: 'club_contact_info', type: 'string', example: 'contact@club-paris.fr', nullable: true, description: 'Club contact email for information requests or membership applications'),
        new OA\Property(property: 'club_website', type: 'string', example: 'https://www.club-paris.fr', nullable: true, description: 'Official club website (complete URL with protocol)'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time when the club was created in the system'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time of the last modification to club information'),
    ]
)]
#[OA\Schema(
    schema: 'Raid',
    type: 'object',
    description: 'Orienteering raid/event. A raid is a sports event organized by a club that groups multiple races. Participants register for the individual races that make up the raid.',
    properties: [
        new OA\Property(property: 'raid_id', type: 'integer', example: 1, description: 'Unique raid identifier (auto-incremented)'),
        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', description: 'Identifier of the raid manager/main organizer. This person coordinates the event and manages registrations'),
        new OA\Property(property: 'club_id', type: 'integer', example: 1, description: 'Identifier of the organizing club. The club is responsible for logistics and raid organization'),
        new OA\Property(property: 'raid_name', type: 'string', example: 'Raid des Montagnes 2024', description: 'Event name (maximum 32 characters). Must be attractive and clearly identify the edition'),
        new OA\Property(property: 'raid_start_insc', type: 'string', format: 'date-time', example: '2024-02-01T00:00:00Z', description: 'Date and time when registration opens. Participants can start registering for races from this date'),
        new OA\Property(property: 'raid_end_insc', type: 'string', format: 'date-time', example: '2024-03-15T23:59:59Z', description: 'Date and time when registration closes. No new registrations are accepted after this date. Must be before the raid start date'),
        new OA\Property(property: 'raid_start', type: 'string', format: 'date-time', example: '2024-04-01T08:00:00Z', description: 'Date and time of raid start (first race). Marks the effective beginning of the event'),
        new OA\Property(property: 'raid_end', type: 'string', format: 'date-time', example: '2024-04-01T18:00:00Z', description: 'Date and time of raid end (last race completed). Marks the official end of the event'),
        new OA\Property(property: 'raid_address', type: 'string', example: 'Parc National des Écrins', nullable: true, description: 'Location where the raid takes place (city, site, park, etc.). Helps participants locate the event'),
        new OA\Property(property: 'raid_image', type: 'string', example: 'raid_images/raid_1.jpg', nullable: true, description: 'Relative path to the raid promotional image. Displayed on the event presentation page'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time when the raid was created in the system'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time of the last modification to raid information'),
        new OA\Property(
            property: 'club',
            ref: '#/components/schemas/Club',
            description: 'Detailed information about the organizing club (relationship loaded with with())',
            nullable: true
        ),
        new OA\Property(
            property: 'organizer',
            ref: '#/components/schemas/User',
            description: 'Detailed information about the raid main organizer (relationship loaded with with())',
            nullable: true
        ),
        new OA\Property(
            property: 'races',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Race'),
            description: 'List of races that make up this raid. A raid can contain multiple races at different levels (beginner, expert, etc.)',
            nullable: true
        ),
    ]
)]
#[OA\Schema(
    schema: 'Race',
    type: 'object',
    description: 'Individual race that is part of a raid. A race represents a specific event with its own rules, schedules, prices, and participation constraints.',
    properties: [
        new OA\Property(property: 'race_id', type: 'integer', example: 1, description: 'Unique race identifier (auto-incremented)'),
        new OA\Property(property: 'raid_id', type: 'integer', example: 1, description: 'Identifier of the parent raid to which this race belongs. A race is always attached to a raid'),
        new OA\Property(property: 'race_id_vik_allocate', type: 'integer', example: 1, description: 'Race type determining participation rules: 1 = Competition (federal license required for all participants), 2 = Recreational/Hiking (open to all). This parameter influences validation checks during registration'),
        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', description: 'Identifier of the organizer responsible for this specific race. May differ from the main raid organizer. Manages race registrations and logistics', nullable: true),
        new OA\Property(property: 'race_name', type: 'string', example: 'Course Expert', description: 'Race name (maximum 32 characters). Must clearly identify the level or category (Expert, Beginner, Family, etc.)'),
        new OA\Property(property: 'race_start', type: 'string', format: 'date-time', example: '2024-04-01T09:00:00Z', description: 'Race start date and time (ISO 8601 format). Corresponds to when teams can start. Must be between raid_start and raid_end'),
        new OA\Property(property: 'race_end', type: 'string', format: 'date-time', example: '2024-04-01T12:00:00Z', description: 'Race end date and time. Deadline by which teams must cross the finish line. Teams arriving after this time may be penalized or disqualified'),
        new OA\Property(property: 'race_min_participant', type: 'integer', example: 1, description: 'Minimum number of participants per team for this race. Used to validate that a team can register (e.g., solo race = 1, duo race = 2)', nullable: true),
        new OA\Property(property: 'race_max_participant', type: 'integer', example: 50, description: 'Maximum total number of participants allowed for this race (all teams combined). Allows limiting registrations for safety or course capacity reasons', nullable: true),
        new OA\Property(property: 'race_difficulty', type: 'string', example: 'Difficile', enum: ['Facile', 'Moyen', 'Difficile'], nullable: true, description: 'Technical and physical difficulty level of the race. Possible values: "Easy" (suitable for beginners), "Medium" (intermediate level), "Hard" (expert level required). Helps participants choose a race suitable for their level'),
        new OA\Property(property: 'race_licprice', type: 'number', format: 'float', example: 25.50, description: 'Registration price for participants licensed with an orienteering federation (in euros). Usually lower than non-licensed prices. If null, uses race_price_adult or race_price_minor based on age', nullable: true),
        new OA\Property(property: 'race_address', type: 'string', example: 'Départ: Parking du Col', description: 'Race start point address or precise location. May differ from the raid main address if multiple races start from different locations', nullable: true),
        new OA\Property(property: 'race_puce', type: 'integer', example: 1, description: 'Indicates if an electronic timing chip is mandatory (0 = Not mandatory, 1 = Mandatory). If race_puce = 1, only licensed participants can participate as they have a chip. Used for races with electronic timing'),
        new OA\Property(property: 'race_min_age', type: 'integer', example: 16, description: 'Minimum age required to participate in this race (in completed years on race day). Calculated from participant birth date (user_birth_date). Restricts dangerous races to sufficiently aged participants', nullable: true),
        new OA\Property(property: 'race_limit_age', type: 'integer', example: 70, description: 'Maximum age allowed to participate in this race (in years). Beyond this age, registration is refused. Used for races with significant physical constraints', nullable: true),
        new OA\Property(property: 'race_major_age', type: 'integer', example: 18, description: 'Age from which a participant is considered an adult for pricing purposes in this race. Determines whether race_price_adult or race_price_minor applies. Can vary by race (some consider 16 as adult, others 18)'),
        new OA\Property(property: 'race_min_team', type: 'integer', example: 2, description: 'Minimum number of participants required per team for registration to be valid. Usually identical to race_min_participant. Used when validating team composition', nullable: true),
        new OA\Property(property: 'race_max_team', type: 'integer', example: 10, description: 'Maximum number of teams allowed to register for this race. Limits total team count for organization or safety reasons. Once reached, new registrations are refused', nullable: true),
        new OA\Property(property: 'race_max_participant_team', type: 'integer', example: 5, description: 'Maximum participants allowed in a single team for this race. Allows defining solo races (1), duo races (2), team races (3-5+). Teams exceeding this limit cannot register', nullable: true),
        new OA\Property(property: 'race_meal_price', type: 'number', format: 'float', example: 15.00, description: 'Optional meal price offered to participants after the race (in euros). If null, no meal is offered. If set, participants can add this option during registration. Payment occurs on race day with the team captain', nullable: true),
        new OA\Property(property: 'race_type', type: 'string', example: 'Solo', description: 'Race format indicating participation mode (Solo, Duo, Team, Relay, etc.). Helps quickly identify the event nature in race lists', nullable: true),
        new OA\Property(property: 'race_price_minor', type: 'number', format: 'float', example: 10.00, description: 'Registration price for minor participants (age < race_major_age) without license (in euros). Usually reduced compared to adult rate. If participant is licensed, race_licprice applies', nullable: true),
        new OA\Property(property: 'race_price_adult', type: 'number', format: 'float', example: 20.00, description: 'Registration price for adult participants (age >= race_major_age) without license (in euros). Standard rate for participants without federal license. Licensed participants pay race_licprice if defined', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time when the race was created in the system (ISO 8601 format)'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time of the last modification to race information (ISO 8601 format)'),
        new OA\Property(
            property: 'raid',
            ref: '#/components/schemas/Raid',
            description: 'Detailed information about the parent raid to which this race belongs (relationship loaded with with()). Contains general event information',
            nullable: true
        ),
        new OA\Property(
            property: 'raceType',
            type: 'object',
            description: 'Race type details (Competition or Recreational/Hiking). This relationship provides the text label corresponding to race_id_vik_allocate',
            nullable: true,
            properties: [
                new OA\Property(property: 'race_id', type: 'integer', example: 1, description: 'Type identifier (1=Competition, 2=Recreational/Hiking)'),
                new OA\Property(property: 'race_label', type: 'string', example: 'Compétition', description: 'Human-readable label of race type'),
            ]
        ),
        new OA\Property(
            property: 'teams',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Team'),
            description: 'List of teams registered for this race (relationship loaded with with()). Shows all participating teams and their status',
            nullable: true
        ),
    ]
)]
#[OA\Schema(
    schema: 'Team',
    type: 'object',
    description: 'Team registered for a race. A team groups one or more participants (according to race rules) and participates in a specific race. The team captain manages registrations and payments.',
    properties: [
        new OA\Property(property: 'team_id', type: 'integer', example: 1, description: 'Unique team identifier (auto-incremented)'),
        new OA\Property(property: 'race_id', type: 'integer', example: 1, description: 'Identifier of the race for which the team is registered. A team participates in one race per registration'),
        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', description: 'Identifier of the team captain. The captain is responsible for registration, team composition, and payment on race day. Receives official communications'),
        new OA\Property(property: 'team_name', type: 'string', example: 'Les Aventuriers', description: 'Team name chosen by the captain (maximum 32 characters). Must be unique for the race. Displayed on the bib and in results'),
        new OA\Property(property: 'team_image', type: 'string', example: 'team_images/team_1.jpg', description: 'Relative path to the team photo or logo. Used for display in team lists and on results pages', nullable: true),
        new OA\Property(property: 'team_bib_number', type: 'string', example: 'A123', description: 'Bib number assigned to the team by the organization. Assigned on race day during bib distribution. Alphanumeric format (e.g., A123, B45, etc.)', nullable: true),
        new OA\Property(property: 'team_has_paid', type: 'integer', example: 0, description: 'Team payment status: 0 = Not paid (default at registration), 1 = Paid (after payment on race day). Payment is made in person by the team captain to the organization. Necessary condition to receive the bib', nullable: true),
        new OA\Property(property: 'team_total_time', type: 'integer', example: 7200, description: 'Total time achieved by the team to complete the race (in seconds). Calculated between start and finish. Null until race is completed. Used for time-based ranking', nullable: true),
        new OA\Property(property: 'team_total_point', type: 'integer', example: 150, description: 'Total points scored by the team during the race. For point-based races (orienteering, multi-activity raids), corresponds to sum of points from found checkpoints. Null for simple timed races. Used for points-based ranking', nullable: true),
        new OA\Property(property: 'team_presence_checked', type: 'integer', example: 0, description: 'Indicates if team presence was verified on race day: 0 = Not verified, 1 = Presence confirmed. First validation step during team arrival check on race morning'),
        new OA\Property(property: 'team_documents_verified', type: 'integer', example: 0, description: 'Indicates if team required documents were verified: 0 = Not verified, 1 = Verified and compliant. Concerns medical certificates, licenses, ID documents according to race requirements. Second validation step on race day'),
        new OA\Property(property: 'team_payment_verified', type: 'integer', example: 0, description: 'Indicates if team payment was verified by the organization: 0 = Not verified, 1 = Payment received and verified. Corresponds to confirmation of payment made by the captain. Third validation step before bib distribution'),
        new OA\Property(property: 'team_bib_distributed', type: 'integer', example: 0, description: 'Indicates if the bib was distributed to the team: 0 = Not distributed, 1 = Bib issued. Final validation step on race day. Team can start once bib is received. Bib number (team_bib_number) must be set'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time when the team registered for the race (ISO 8601 format)'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time of the last modification to team information (ISO 8601 format)'),
        new OA\Property(
            property: 'race',
            ref: '#/components/schemas/Race',
            description: 'Detailed information about the race for which the team is registered (relationship loaded with with()). Contains race rules, schedules, and prices',
            nullable: true
        ),
        new OA\Property(
            property: 'captain',
            ref: '#/components/schemas/User',
            description: 'Detailed information about the team captain (relationship loaded with with()). The captain is the user who created the team and manages it',
            nullable: true
        ),
        new OA\Property(
            property: 'participants',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/User'),
            description: 'Complete list of team members including the captain (relationship loaded with with()). Number of participants must respect race constraints (race_min_participant, race_max_participant_team)',
            nullable: true
        ),
    ]
)]
#[OA\Schema(
    schema: 'Member',
    type: 'object',
    description: 'Club member. Represents a user affiliation to a club with their federal license. Members benefit from preferential rates and can participate in competitions.',
    properties: [
        new OA\Property(property: 'club_id', type: 'integer', example: 1, description: 'Identifier of the club to which the member is affiliated. A user can be a member of multiple clubs'),
        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', description: 'Identifier of the user who is a club member. References the user who has this club affiliation'),
        new OA\Property(property: 'memb_license_number', type: 'integer', example: 123456, description: 'Federal license number of the member (issued by the orienteering federation). This unique number identifies the member at national level and gives access to licensed rates (race_licprice) and races requiring electronic chips (race_puce=1)', nullable: true),
        new OA\Property(property: 'validated_status', type: 'integer', example: 1, description: 'Validation status of club affiliation: 0 = Pending validation by club manager, 1 = Validated and active. When a user requests to join a club, their status is initially 0. The club manager must validate it (set to 1) for the affiliation to be effective and member to enjoy benefits'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time of club membership request or affiliation creation (ISO 8601 format)'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00Z', description: 'Date and time of the last modification to the affiliation (validation, license number update, etc.) - ISO 8601 format'),
        new OA\Property(
            property: 'user',
            ref: '#/components/schemas/User',
            description: 'Detailed information about the club member user (relationship loaded with with()). Contains member personal data',
            nullable: true
        ),
    ]
)]
#[OA\Schema(
    schema: 'PaginatedResponse',
    type: 'object',
    description: 'Standard Laravel paginated response wrapper. Used for all endpoints returning paginated lists of elements. Allows browsing results page by page to improve performance and user experience.',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(type: 'object'),
            description: 'Array containing the elements of the current page. The type of objects depends on the called endpoint (User, Race, Team, etc.). Contains between 0 and per_page elements'
        ),
        new OA\Property(property: 'current_page', type: 'integer', example: 1, description: 'Number of the currently displayed page (starts at 1). Used to know which page of results is returned'),
        new OA\Property(property: 'per_page', type: 'integer', example: 15, description: 'Maximum number of elements per page. Set by the server (usually 15 by default in Laravel). Determines the size of each results page'),
        new OA\Property(property: 'total', type: 'integer', example: 45, description: 'Total number of elements in the complete collection (all pages combined). Allows calculating the total number of pages and displaying information like "45 results found"'),
        new OA\Property(property: 'last_page', type: 'integer', example: 3, description: 'Number of the last available page. Automatically calculated from total and per_page (ceil(total / per_page)). Used to disable "Next page" button when current_page = last_page'),
        new OA\Property(property: 'from', type: 'integer', example: 1, description: 'Position of the first element of the current page in the complete collection. For example, on page 2 with 15 elements per page, from = 16. Null if page is empty'),
        new OA\Property(property: 'to', type: 'integer', example: 15, description: 'Position of the last element of the current page in the complete collection. For example, on page 2 with 15 elements per page, to = 30. Allows displaying "Showing 16 to 30 of 45 results". Null if page is empty'),
    ]
)]
#[OA\Schema(
    schema: 'ValidationError',
    type: 'object',
    description: 'Validation error response returned by Laravel when submitted data does not comply with validation rules (Form Requests). HTTP code 422 (Unprocessable Entity). Allows the client to know precisely which fields are invalid and why.',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.', description: 'General error message indicating validation failed. Standard Laravel text: "The given data was invalid." or equivalent translation. General information message for the user'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            description: 'Object containing detailed validation errors, organized by field name. Each key is the name of an invalid field, and each value is an array of error messages for that field. Allows displaying errors below relevant form fields. May contain multiple errors per field if multiple rules are violated',
            example: [
                'field_name' => ['Error message 1', 'Error message 2'],
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'ErrorResponse',
    type: 'object',
    description: 'Generic error response returned by the API for errors other than validation errors. Used for business logic errors, missing resources (404), authorization errors (403), server errors (500), etc. The HTTP code always accompanies this response to indicate the error type.',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'An error occurred', description: 'Main error message intended to be displayed to the user. Describes the error in an understandable way (e.g., "Race not found", "Access denied", "Registration is closed", etc.). Short and explicit message'),
        new OA\Property(property: 'error', type: 'string', example: 'Detailed error message', description: 'Optional detailed technical error message. May contain additional debugging information (stack traces, technical details, etc.). Generally displayed only in development mode. Null in production for security reasons', nullable: true),
    ]
)]
class Schemas
{
    // This class only contains OpenAPI schema definitions
}
