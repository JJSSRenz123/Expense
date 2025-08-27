<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
  </head>
  <body class="bg-[#f9fafb]">
   <header class="bg-gradient-to-r from-blue-400 to-emerald-500 shadow-xl p-4 text-white">
        <div class="container mx-20 px-0.5 py-5">
          <div class="flex items-center gap-3 mb-2">
            <img src="/storage/images/wallet.png" width="50" alt="Wallet">
            <h1 class="text-4xl font-bold">Expense Tracker</h1>
          </div>
          <p class="text-2xl text-gray-200">
            Take control of your finances and track your spending
          </p>
        </div>
      </header>   
      <!-- ------------------ -->
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 p-5 ">
      <div class="bg-gradient-to-r from-blue-400 to-blue-300 shadow-xl rounded-2xl text-white">
        <div class="p-9">
         <div class="flex items-center justify-between">
            <div>
              <p class="text-white/80 text-lg font-medium">
              Total Money
              </p>
              <p class="text-3xl font-bold text-white ">            
              ฿{{ number_format($totalmoney, 2) }}
              </p>          
            </div>
        <img src="/storage/images/baht.png" alt="Icon" class="h-8 w-8 object-contain " />
      </div>
    </div>
  </div>

  <div class="shadow-lg rounded-2xl text-white">
    <div class="p-11">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-black/50 text-lg font-medium">
           Total Expenses
          </p>
          <p class="text-3xl font-bold text-black ">            
            ฿{{ number_format($totalexpenses, 2) }}
          </p>          
        </div>
        <img src="/storage/images/calendar.png" alt="Icon" class="h-8 w-8 object-contain" />
      </div>
    </div>
  </div>

  <!-- ปุ่ม/กล่อง Total Income -->
<div onclick="openModal()" class="cursor-pointer shadow-lg rounded-2xl text-white bg-white hover:shadow-xl transition">
  <div class="p-11">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-black/50 text-lg font-medium">Total Income</p>
        <p class="text-3xl font-bold text-black">฿{{ number_format($totalincome, 2) }}</p>
      </div>
      <img src="/storage/images/trend.png" alt="Icon" class="h-8 w-8 object-contain" />
    </div>
  </div>
</div>

<!-- Popup Modal -->
<div id="popupModal" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center hidden">
  <div class="bg-white rounded-lg w-full max-w-lg p-6 relative shadow-xl animate-fade-in">
    <!-- ปุ่มปิด -->
    <button onclick="closeModal()" class="absolute top-3 right-4 text-gray-500 hover:text-gray-800 text-2xl">
      &times;
    </button>
    <div class="text-xl font-family font-bold mb-4">
      <p class="flex items-center gap-2 text-xl font-semibold text-black">
        <img src="/storage/images/plus.png" alt="Plus Icon" class="w-5 h-5" />
        Add New Income
      </p>
    </div>
    <form method="POST" action="{{ route('income.sql') }}">
      @csrf
      <input type="hidden" name="type" value="income">

      <!-- จำนวนเงิน + วันที่ -->
      <div class="mb-4">
  <!-- Row of labels -->
  <div class="flex gap-4 mb-2">
    <label for="amount" class="w-1/2 font-bold text-black">Amount *</label>
    <label for="date" class="w-1/2 font-bold text-black">Date *</label>
  </div>

  <!-- Row of inputs -->
  <div class="flex gap-4">
    <!-- Amount input -->
    <div class="relative w-1/2">
      <img src="/storage/images/baht1.png" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 pointer-events-none" />
      <input 
        type="number" 
        name="amount" 
        id="amount"
        placeholder="0.00"
        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 focus:outline-none"
        required 
      />
    </div>

    <!-- Date input -->
    <div class="w-1/2">
      <input 
        type="date" 
        name="date" 
        id="date"
        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 focus:outline-none"
        required 
      />
    </div>
  </div>
</div>

      <!-- หมวดหมู่ -->
      <div class="mb-4">
        <label class="font-bold">category *</label>
        <select name="category"
          class="w-full px-4 py-3 rounded-md border border-gray-300 focus:ring-blue-500 mt-2" required>
          <option value="" disabled selected>Select a category</option>
          <option value="Salary">🟢 Salary</option>
          <option value="Bonus">🟡 Bonus</option>
          <option value="Interest">🔴 Interest</option>
          <option value="Other">🔵 Other</option>
        </select>
      </div>

      <!-- คำอธิบาย -->
      <div class="mb-4">
        <label class="font-bold">Description *</label>
        <textarea name="description" rows="3" placeholder="Description..."
          class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-blue-500 mt-2" required></textarea>
      </div>

      <!-- ปุ่มส่ง -->
      <button type="submit"
        class="w-full text-white bg-gradient-to-r from-blue-400 to-blue-300 
         rounded-lg text-xl px-5 py-4 text-center me-2 mb-2
         shadow-md hover:shadow-lg hover:shadow-blue-100 transition-all duration-300">
        + Add New Income
      </button>
    </form>
  </div>
</div>

<!-- ✅ JavaScript เปิด/ปิด Modal -->
<script>
  function openModal() {
    document.getElementById('popupModal').classList.remove('hidden');
  }

  function closeModal() {
    document.getElementById('popupModal').classList.add('hidden');
  }

  // ปิดเมื่อคลิกนอก modal
  document.addEventListener('click', function (event) {
    const modal = document.getElementById('popupModal');
    const modalBox = modal.querySelector('.bg-white');
    if (!modal.classList.contains('hidden') && !modalBox.contains(event.target) && !event.target.closest('.bg-white')) {
      closeModal();
    }
  });
</script>

<style>
  @keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .animate-fade-in {
    animation: fade-in 0.3s ease-out;
  }
</style>


  <div class="shadow-lg rounded-2xl text-white">
    <div class="p-11">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-black/50 text-lg font-medium">
           Transactions
          </p>
          <p class="text-3xl font-bold text-black ">            
            {{ $totalcount }}
          </p>          
        </div>
        <img src="/storage/images/diagram.png" alt="Icon" class="h-8 w-8 object-contain" />
      </div>
    </div>
  </div>
</div>


<div class="bg-white rounded-2xl mx-5 py-5" >
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-10 p-5 ">

    <!-- รวมค่าอาหาร -->
    <div class="bg-[#fafcfc] rounded-2xl text-white border border-gray-200 ">
      <div class="p-5">       
          <div class="flex items-start space-x-6">
            <img src="/storage/images/circle_orange.png" alt="Icon" class="h-5 w-5 mt-5" />  
          <div>
            <p class="text-black text-lg font-medium">Food & Dining</p>
            <p class="text-black/50">฿{{ number_format($totalFoodDining, 2) }}</p>
      </div>    
      </div>      
    </div>
  </div>

  <!-- รวมค่าเดินทาง -->
  <div class="bg-[#fafcfc] rounded-2xl text-white border border-gray-200 ">
      <div class="p-5">       
          <div class="flex items-start space-x-6">
            <img src="/storage/images/circle_purple.png" alt="Icon" class="h-5 w-5 mt-5" />  
          <div>
            <p class="text-black text-lg font-medium">Travel expenses</p>
            <p class="text-black/50">฿{{ number_format($totaltravel, 2) }}</p>
      </div>    
      </div>      
    </div>
  </div>

  <!-- รวมค่าซื้อของ -->
  <div class="bg-[#fafcfc] rounded-2xl text-white border border-gray-200 ">
      <div class="p-5">       
          <div class="flex items-start space-x-6">
            <img src="/storage/images/circle_yellow.png" alt="Icon" class="h-5 w-5 mt-5" />  
          <div>
            <p class="text-black text-lg font-medium">Shopping</p>
            <p class="text-black/50">฿{{ number_format($totalshopping, 2) }}</p>
      </div>    
      </div>      
    </div>
  </div>

  <!-- รวมค่าเข้าโรงบาล -->
  <div class="bg-[#fafcfc] rounded-2xl text-white border border-gray-200 ">
      <div class="p-5">       
          <div class="flex items-start space-x-6">
            <img src="/storage/images/circle_green.png" alt="Icon" class="h-5 w-5 mt-5" />  
          <div>
            <p class="text-black text-lg font-medium">Health & Medical</p>
            <p class="text-black/50">฿{{ number_format($totalhealth, 2) }}</p>
      </div>    
      </div>      
    </div>
  </div>

  <!-- รวมค่าอื่นๆ -->
  <div class="bg-[#fafcfc] rounded-2xl text-white border border-gray-200 ">
      <div class="p-5">       
          <div class="flex items-start space-x-6">
            <img src="/storage/images/circle_blue.png" alt="Icon" class="h-5 w-5 mt-5" />  
          <div>
            <p class="text-black text-lg font-medium">Other</p>
            <p class="text-black/50">฿{{ number_format($totalother, 2) }}</p>
      </div>    
      </div>      
    </div>
  </div>

</div>

</div>


 <!-- --------------------------- -->
<div class="flex gap-10 p-5">  
  <div class="basis-[35%] shadow-lg p-4 rounded">
    <p class="flex items-center gap-2 text-xl font-semibold text-black ">
      <img src="/storage/images/plus.png" alt="Plus Icon" class="w-5 h-5" />     
      Add New Expense
    </p>
    <div class="mt-6 font-bold">
    <label>Amount *</label>
    <label class="ml-60">Date *</label>  
    </div>    

    <form action="{{ route('expenses.sql') }}" method="POST">
      @csrf
  <!-- กล่องจำนวนเงิน + วันที่ -->
  <div class="mt-2 flex gap-4">
    <!-- Input: จำนวนเงิน -->
    <div class="relative w-1/2">
      <img
        src="/storage/images/baht1.png"
        alt="Baht Icon"
        class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 pointer-events-none"
      />
      <input
        type="number"
        id="amount"
        name="amount"
        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
        placeholder="0.00"
        required
      />
    </div>

    <!-- Input: วันที่ -->
    <div class="w-1/2">
      <input
        type="date"
        id="date"
        name="date"
        class="w-full pl-4 pr-4 py-3 border border-gray-300 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
        required
      />
    </div>
  </div>

  <!-- Label: หมวดหมู่ -->
  <div class="mt-6">
    <label class="font-bold">Category *</label>
  </div>

  <!-- Dropdown -->
  <div class="mt-2">
    <select
      name="category"
      class="w-full px-4 py-3 rounded-md border border-gray-300 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none"
      required
    >
      <option value="" disabled selected>Select a category</option>
      <option value="Food & Dining">🟠  Food & Dining</option>
      <option value="Travel expenses">🟣  Travel expenses</option>
      <option value="Shopping">🟡  Shopping</option>
      <option value="Health & Medical">🟢  Health & Medical</option>
      <option value="Other">🔵  Other</option>
    </select>
  </div>

  <!-- Label: คอมเม้น -->
  <div class="mt-6">
    <label class="font-bold">Description *</label>
  </div>
  <div class="mt-2 text-black">
    <textarea 
      name="description" 
      id="description" 
      rows="4"
      placeholder="กรอกรายละเอียดที่นี่..." 
      class="w-full pl-2 py-3 border border-gray-300 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none">      
    </textarea>
  </div>

  <!-- ปุ่ม -->
  <div class="mt-4">  
    <button type="submit" 
    class="w-full text-white bg-gradient-to-r from-blue-400 to-blue-300 
         rounded-lg text-xl px-5 py-4 text-center me-2 mb-2
         shadow-md hover:shadow-lg hover:shadow-blue-100 transition-all duration-300">
    +  Add New Expense</button>
  </div>
</form>
  </div>

  <!-- ฝั่งขวา -->
  <div class="basis-[65%] bg-white p-4 rounded shadow">
    <div class="flex items-center mb-4">
    <img src="/storage/images/plus.png" alt="Plus Icon" class="w-5 h-5 mr-2" />
    <p class="text-2xl font-semibold text-gray-800">Recent Expenses</p>
  </div>
    
    @if(count($expenses) > 0)
    <form method="GET" action="{{ route('expenses.filter') }}" class="mb-4 flex items-center gap-2">
    <input type="date" name="start_date" 
           value="{{ request('start_date') }}" 
           class="border border-gray-300 rounded p-2" />

    <span>To</span>

    <input type="date" name="end_date" 
           value="{{ request('end_date') }}" 
           class="border border-gray-300 rounded p-2" />

    <button type="submit" class="w-25 text-white bg-gradient-to-r from-blue-400 to-blue-300 
         rounded-lg text-xl px-5 py-2 text-center 
         shadow-md hover:shadow-lg hover:shadow-blue-100 transition-all duration-300">
        Search
    </button>

    <a href="{{ url('/') }}"
       class=" text-black px-4 py-3 bg-[#fafcfc] rounded-2xl border border-gray-200">
        Return
    </a>
</form>

    <table class="w-full text-left border-collapse">
        <thead>
            <!-- <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <th class="py-3 px-4">วันที่</th>
                <th class="py-3 px-4">หมวดหมู่</th>
                <th class="py-3 px-4">จำนวนเงิน</th>
                <th class="py-3 px-4">รายละเอียด</th>
            </tr> -->
        </thead>
        <tbody class="text-gray-700">
            @foreach($expenses as $expense)
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="py-3 px-4">{{ $expense->date }}</td>
                <td class="py-3 px-4">{{ $expense->category }}</td>
                <td class="py-3 px-4">฿{{ number_format($expense->amount, 2) }}</td>
                <td class="py-3 px-4">{{ $expense->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
   <div class="mt-4">
    {{ $expenses->appends(request()->query())->links('pagination::tailwind') }}
</div>

    @else
    <p class="text-gray-600">ยังไม่มีข้อมูลรายจ่าย</p>
    <a href="{{ url('/') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded">
    ← กลับหน้าหลัก
</a>
    @endif
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'ผิดพลาด',
            text: '{{ session("error") }}',
            timer: 3000,
            timerProgressBar: true,
        });
    @elseif (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'สำเร็จ',
            text: '{{ session("success") }}',
            timer: 3000,
            timerProgressBar: true,
        });
    @endif
</script>

  </body>
</html>