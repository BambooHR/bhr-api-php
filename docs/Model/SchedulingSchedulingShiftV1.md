# # SchedulingSchedulingShiftV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The ID of the shift. This can be the UUIDv7 of the shift instance, or a composite ID (&lt;recurringShiftDefinitionId&gt;_&lt;recurrenceId&gt;) for uninstantiated recurring shifts. | [readonly]
**schedule_id** | **string** | The ID of the schedule the shift belongs to. |
**name** | **string** | The name of the shift. | [optional]
**status** | **string** | The status of the shift. |
**color** | **string** | 6 character color hex code. |
**capacity** | **int** | The expected headcount for the shift. Null when capacity is not tracked for this shift. | [optional]
**claimable** | **bool** | Whether employees can claim this shift. |
**claims_require_approval** | **bool** | Whether a claim on this shift requires manager approval before it takes effect. |
**start** | **\DateTime** | UTC timestamp of the start of the shift. |
**end** | **\DateTime** | UTC timestamp of the end of the shift. |
**timezone** | **string** | The timezone for the shift. |
**recurrence_rule** | **string** | The recurrence rule. Follows the iCalendar RFC 5545 RRULE syntax. | [optional]
**recurrence_id** | **string** | The stable identifier for a recurrence, which is the original start of shift according to recurrence rules. Null for non-recurring shifts. | [optional]
**recurrence_dtstart** | **string** | The UTC start time for a recurring shift and the anchor point for the recurrence rule. Null for non-recurring shifts. | [optional]
**recurrence_dtend** | **string** | The UTC end time for a recurring shift. Null for non-recurring shifts. | [optional]
**recurrence_until** | **string** | The UTC datetime when the recurrence series stops generating new occurrences (UNTIL in RRULE). Null for non-recurring shifts. | [optional]
**employee_ids** | **int[]** | The list of employee IDs currently assigned. | [optional]
**unpublished_changes** | **object** | The pending changes that have not been published. Restrictable: null, and listed in &#x60;_restrictedFields&#x60;, when the caller cannot manage the shift&#39;s schedule. | [optional]
**created_at** | **\DateTime** | UTC timestamp when the shift was created | [optional] [readonly]
**updated_at** | **\DateTime** | UTC timestamp when the shift was last updated | [optional] [readonly]
**deleted_at** | **\DateTime** | UTC timestamp when the shift was deleted | [optional] [readonly]
**_restricted_fields** | **string[]** | Fields withheld from the caller, each set to null. Present only when a field is restricted. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
