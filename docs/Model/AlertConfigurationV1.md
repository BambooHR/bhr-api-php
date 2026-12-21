# # AlertConfigurationV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier of this alert configuration. | [optional]
**bamboo_alert_id** | **int** | The identifier of the alert template this configuration is based on. Resolve template identifiers to a name and group with **List Alert Templates** (&#x60;list-alert-templates&#x60;), which exposes the same identifier as &#x60;id&#x60;. | [optional]
**schedule** | **string** | The schedule for the company alert. | [optional]
**due_within** | **int** | How far ahead of the due date the alert fires, counted in units of &#x60;dueInterval&#x60;. Only meaningful for alert templates that track a due date. | [optional]
**due_interval** | **string** | The unit that &#x60;dueWithin&#x60; is counted in. | [optional]
**send_to_employee** | **bool** | Whether the alert should be sent to employees. | [optional]
**send_to_manager** | **bool** | Whether the alert should be sent to managers. | [optional]
**send_to_admin** | **bool** | Whether the alert should be sent to admins. | [optional]
**editor_user_id** | **int** | The user ID of the user who last saved this configuration. Set by the server on create and update; a value supplied in a request body is ignored. Null for configurations that have never been edited. | [optional]
**last_edited** | **\DateTime** | When this configuration was last saved, as a UTC timestamp. Read-only: the server sets it on every create and update, so do not send it in a request body. Null for configurations that have never been edited. | [optional]
**custom_message** | **string** | Custom body text for the alert email. Null means the alert&#39;s default body is used. Limited to 1024 bytes; multibyte characters consume more than one byte each. | [optional]
**custom_subject** | **string** | Custom subject line for the alert email. Null means the alert&#39;s default subject is used. Limited to 250 bytes; multibyte characters consume more than one byte each. | [optional]
**group_by** | **string** | Groups the recipients of a summary-style alert by this employee attribute. Null means no grouping. | [optional]
**limit_training_to_required** | **bool** | Whether the training should be limited to required training. | [optional]
**run_at_time** | **string** | Time of day the alert is sent, formatted as &#x60;HH:MM:SS&#x60; such as &#x60;07:00:00&#x60;. Interpreted in &#x60;runAtTimeZone&#x60;. | [optional]
**run_at_time_zone** | **string** | IANA time zone name that &#x60;runAtTime&#x60; is evaluated in, such as &#x60;America/Denver&#x60;. Null means the company&#39;s own time zone is used. | [optional]
**include_position** | **bool** | Whether the alert should include position. | [optional]
**include_location** | **bool** | Whether the alert should include location. | [optional]
**additional_recipient_emails** | **string[]** | Never persisted by this API. A &#x60;GET&#x60;, both the list and the single-read, always returns an empty array, while a create or replace response echoes back whatever was submitted; that echo does not mean the value was stored. | [optional]
**employee_ids** | **string[]** | Internal employee IDs. Never persisted by this API: a read always returns an empty array, while a create or replace response echoes back whatever was submitted; that echo does not mean the value was stored. | [optional]
**list_value_ids** | **int[]** | Never persisted by this API. A &#x60;GET&#x60;, both the list and the single-read, always returns an empty array, while a create or replace response echoes back whatever was submitted; that echo does not mean the value was stored. Use &#x60;filterListValueIds&#x60; to scope an alert by list value. | [optional]
**filter_list_value_ids** | **int[]** | List value IDs the alert is scoped to, such as specific departments or locations. An empty array means the alert is not scoped by list value. | [optional]
**user_ids** | **int[]** | Never persisted by this API. A &#x60;GET&#x60;, both the list and the single-read, always returns an empty array, while a create or replace response echoes back whatever was submitted; that echo does not mean the value was stored. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
