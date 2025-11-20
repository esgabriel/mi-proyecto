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
    <td>Error: {{row.JsonRequest.message}}</td>
   
  </tr>
  <tr>
    <td>Line: {{row.JsonRequest.line}}</td>
  
  </tr>
  <tr>
    <td>Code: {{row.JsonRequest.code}}</td>
  
  </tr>
  <tr>
    <td>file: {{row.JsonRequest.file}}</td>
  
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

