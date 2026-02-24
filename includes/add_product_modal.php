<div id="productModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[40px] shadow-2xl p-10 relative max-h-[90vh] overflow-y-auto custom-scrollbar">
        <button onclick="closeModal()" class="absolute top-6 right-8 text-gray-400 text-2xl hover:text-gray-600 transition-colors">&times;</button>
        <h2 class="text-2xl font-bold mb-2 text-gray-900">Add New Item</h2>
        <p class="text-xs text-gray-400 mb-8 font-medium">Fill in the details to add a new item to your inventory.</p>
        <form action="add_product_action.php" method="POST" enctype="multipart/form-data" class="space-y-5">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Item Title</label>
                <input type="text" name="title" required placeholder="e.g. Organic Bananas" 
                    class="w-full px-5 py-3 bg-gray-50 rounded-2xl border border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none text-sm">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Description</label>
                <textarea name="description" rows="2" placeholder="Brief item details..." 
                    class="w-full px-5 py-3 bg-gray-50 rounded-2xl border border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none text-sm"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Price ($)</label>
                    <input type="number" step="0.01" name="price" required 
                        class="w-full px-5 py-3 bg-gray-50 rounded-2xl border border-transparent focus:border-blue-500 transition-all outline-none text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Quantity</label>
                    <input type="number" name="quantity" required 
                        class="w-full px-5 py-3 bg-gray-50 rounded-2xl border border-transparent focus:border-blue-500 transition-all outline-none text-sm">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Select Category</label>
                <select name="category_id" required 
                        class="w-full px-5 py-3 bg-gray-50 rounded-2xl border border-transparent focus:border-blue-500 transition-all outline-none text-sm appearance-none cursor-pointer">
                    <option value="">Choose a category...</option>
                    <?php
                    $cat_query = "SELECT * FROM tbl_category";
                    $cat_result = $conn->query($cat_query);
                    while($cat = $cat_result->fetch_assoc()) {
                        echo "<option value='".$cat['id']."'>".htmlspecialchars($cat['category_name'])."</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Item Image</label>
                <div class="flex items-center justify-center w-full">
                    <label for="file-upload" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-100 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <p id="file-name" class="text-sm text-gray-500">Click to upload image</p>
                        </div>
                        <input id="file-upload" type="file" name="image" class="hidden" required onchange="displayFileName(this)" />
                    </label>
                </div>
            </div>

            <button type="submit" name="add_product" class="w-full bg-[#0073E6] text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 mt-2">
                Save Product
            </button>
        </form>
    </div>
</div>
 <!-- <style>
.custom-scrollbar::-webkit-scrollbar { width: 5px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
</style>  -->
<script>
function displayFileName(input) {
    const fileName = input.files[0].name;
    document.getElementById('file-name').innerHTML = "✅ " + fileName;
}
</script>