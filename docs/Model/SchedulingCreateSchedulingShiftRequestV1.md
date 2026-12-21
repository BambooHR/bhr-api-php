# # SchedulingCreateSchedulingShiftRequestV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**schedule_id** | **string** | The ID of the schedule the shift belongs to. |
**name** | **string** | The name of the shift. | [optional]
**status** | **string** | The status of the shift. |
**color** | **string** | 6 character color hex code. |
**timezone** | **mixed** | The timezone for the shift. Defaults to schedule timezone. |
**capacity** | **int** | The expected headcount for the shift. If null, has no restrictions. | [optional]
**claimable** | **bool** | Whether employees can claim this shift. A claimable shift must have a capacity: a request that would leave the shift claimable with a null capacity is rejected with a 422. Not gated by any release toggle. | [optional] [default to false]
**claims_require_approval** | **bool** | Whether a claim on this shift requires manager approval. Defaults to the schedule&#39;s claimsRequireApprovalDefault when omitted. | [optional]
**employee_ids** | **int[]** | What employees are assigned to this shift? | [optional]
**start** | **\DateTime** | UTC timestamp of the start of the shift. |
**end** | **\DateTime** | UTC timestamp of the end of the shift. |
**recurrence_rule** | **string** | The recurrence rule. Follows the iCalendar RFC 5545 RRULE syntax. | [optional]
**recurrence_dtstart** | **string** | The UTC start time for a recurring shift (anchor point for the recurrence rule). | [optional]
**recurrence_dtend** | **string** | The UTC end time for a recurring shift. | [optional]
**recurrence_until** | **string** | The UTC datetime when the recurrence series stops generating new occurrences (UNTIL in RRULE). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
