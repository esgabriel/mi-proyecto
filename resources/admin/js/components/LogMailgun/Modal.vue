<template>
    <div class="card">
     




        
   <!-- The Modal -->
   <div class="modal" id="exampleModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Values</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table>
  <tr>
    <td>Event: {{row.JsonRequest['event-data'].event}}</td>
   
  </tr>
  <tr>
    <td>Sender: {{row.JsonRequest['event-data'].envelope.sender}}</td>
  
  </tr>
  <tr>
    <td>Sending-ip: {{row.JsonRequest['event-data'].envelope['sending-ip']}}</td>
  
  </tr>
  <tr>
    <td>Targets: {{row.JsonRequest['event-data'].envelope.targets}}</td>
  
  </tr>
</table>
                  
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    </div>

</template>

<script>
export default {
    props: {
        row: {
            type: Object,
            default: () => ({}),
        }
    }
}
</script>

<style scoped>

</style>

